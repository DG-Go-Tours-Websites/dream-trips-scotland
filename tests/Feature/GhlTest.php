<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Package;
use App\Models\QuizStep;
use App\Models\TourType;
use App\Services\Ghl\GhlFields;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\SendsEnquiries;
use Tests\TestCase;

/** Every request to GoHighLevel here is faked. phpunit.xml also blanks the real credentials. */
class GhlTest extends TestCase
{
    use RefreshDatabase, SendsEnquiries;

    private const BASE = 'https://services.leadconnectorhq.com';

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepareEnquiries();
        QuizStep::create(['key' => 'season', 'question' => 'When?'])->options()->create(['label' => 'Summer', 'value' => 'Summer']);
    }

    public function test_real_credentials_are_never_present_in_tests(): void
    {
        $this->assertEmpty(config('services.ghl.token'));
        $this->assertEmpty(config('services.ghl.location_id'));
    }

    public function test_the_payload_carries_tracking_fields_from_every_form(): void
    {
        $this->connect();
        $coach = TourType::create(['name' => 'Coach Tours', 'slug' => 'coach-tours', 'packages_heading' => 'Coach Tours']);
        $package = Package::create(['title' => 'Real Tour', 'slug' => 'real-tour', 'tour_type_id' => $coach->id]);
        $forms = [
            ['quiz', 'Hero quiz', ['quiz' => ['season' => 'Summer']]],
            ['modal', 'Header quote', []],
            ['modal', 'Package quote', ['package_id' => $package->id]],
            ['modal', 'Ask Us A Question', []],
            ['package', 'Package page', ['package_id' => $package->id]],
            ['contact', 'Contact page', []],
            ['quote', 'Quote page', []],
        ];

        foreach ($forms as $i => [$uid, $form, $extra]) {
            $this->withCookie('dts_first', $this->touch(['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'spring', 'utm_term' => 'tours', 'utm_content' => 'ad1', 'gclid' => 'g1', 'gbraid' => 'gb1', 'wbraid' => 'wb1', 'referrer' => 'https://www.google.com/', 'landing_page' => 'http://localhost/self-drive']))
                ->withCookie('dts_last', $this->touch(['utm_source' => 'newsletter', 'landing_page' => 'http://localhost/coach-tours']))
                ->withServerVariables(['REMOTE_ADDR' => "10.0.0.{$i}"])
                ->post('/enquiry', $this->enquiryData($extra + ['uid' => $uid, 'form_name' => $form]))
                ->assertRedirect('/thank-you');

            $body = $this->lastUpsert();
            $fields = $this->namedFields($body);

            foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'referrer', 'landing_page_url', 'form_name'] as $name) {
                $this->assertArrayHasKey("{$name}_first", $fields, "{$form}: {$name}_first");
                $this->assertArrayHasKey("{$name}_last", $fields, "{$form}: {$name}_last");
            }
            $this->assertSame('google', $fields['utm_source_first']);
            $this->assertSame('http://localhost/self-drive', $fields['landing_page_url_first']);
            $this->assertSame('newsletter', $fields['utm_source_last']);
            $this->assertSame('', $fields['gclid_last']);
            $this->assertSame($form, $fields['form_name_last']);
            $this->assertSame('Yes', $fields[GhlFields::CONSENT_GIVEN]);
            $this->assertNotEmpty($fields[GhlFields::CONSENT_TIMESTAMP]);
            $this->assertNotEmpty($fields[GhlFields::CONSENT_VERSION]);
            $this->assertSame('+12125550147', $body['phone']);
            $this->assertArrayNotHasKey('tags', $body); // upsert would replace existing tags

            if ($uid === 'quiz') {
                $this->assertSame('Summer', $fields[GhlFields::quiz('season')]);
                $this->assertSame('When? Summer', $fields[GhlFields::QUIZ_ALL]);
            }
        }

        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/contacts/c1/tags')
            && $request['tags'] === ['Example Brand', 'newsletter', 'Coach Tours', 'Package page']);
        $this->assertSame(count($forms), Enquiry::where('ghl_status', 'synced')->where('ghl_contact_id', 'c1')->count());
        Http::assertSent(fn ($request) => str_starts_with($request->url(), self::BASE) && $request->hasHeader('Authorization', 'Bearer secret-token'));
    }

    public function test_an_existing_first_touch_is_not_overwritten(): void
    {
        $this->connect(['id' => 'c1', 'customFields' => [['id' => $this->fieldId('utm_source_first'), 'value' => 'original']]]);

        $this->withCookie('dts_first', $this->touch(['utm_source' => 'google']))->post('/enquiry', $this->enquiryData());

        $body = $this->lastUpsert();
        $names = array_keys($this->namedFields($body));
        $this->assertEmpty(array_filter($names, fn ($name) => str_ends_with($name, '_first')));
        $this->assertContains('utm_source_last', $names);
        $this->assertArrayNotHasKey('source', $body);
    }

    public function test_a_failure_is_recorded_and_never_blocks_the_enquiry(): void
    {
        config(['services.ghl.token' => 'secret-token', 'services.ghl.location_id' => 'loc1']);
        Http::fake($this->fakeRecaptcha() + [self::BASE.'/*' => Http::response(['message' => 'Unauthorized'], 401)]);

        $this->post('/enquiry', $this->enquiryData())->assertRedirect('/thank-you');

        $enquiry = Enquiry::sole();
        $this->assertSame('failed', $enquiry->ghl_status);
        $this->assertStringContainsString('401', $enquiry->ghl_error);
        $this->assertStringNotContainsString('secret-token', $enquiry->ghl_error);
    }

    public function test_setup_creates_only_the_missing_fields(): void
    {
        config(['services.ghl.token' => 'secret-token', 'services.ghl.location_id' => 'loc1']);
        $all = array_keys(GhlFields::definitions());
        $existing = [];
        foreach (array_slice($all, 2) as $name) {
            $existing[] = ['id' => $this->fieldId($name), 'name' => $name];
        }
        Http::fake([self::BASE.'/locations/loc1/customFields' => fn ($request) => $request->method() === 'GET'
            ? Http::response(['customFields' => $existing])
            : Http::response(['customField' => ['id' => 'new', 'name' => $request['name']]], 201)]);

        $this->artisan('ghl:setup')->expectsOutputToContain("Created: {$all[0]}")->assertSuccessful();

        $created = Http::recorded(fn ($request) => $request->method() === 'POST')->map(fn ($pair) => $pair[0]['name'])->all();
        $this->assertSame(array_slice($all, 0, 2), array_values($created));
    }

    public function test_commands_refuse_to_run_while_the_integration_is_off(): void
    {
        $this->artisan('ghl:setup')->assertFailed();
        $this->artisan('ghl:test')->assertFailed();
        Http::assertNothingSent();
    }

    /** Fake a connected sub-account where every custom field exists. */
    private function connect(?array $existingContact = null): void
    {
        config(['services.ghl.token' => 'secret-token', 'services.ghl.location_id' => 'loc1']);
        $fields = array_map(fn ($name) => ['id' => $this->fieldId($name), 'name' => $name], array_keys(GhlFields::definitions()));

        Http::fake($this->fakeRecaptcha() + [
            self::BASE.'/locations/loc1/customFields' => Http::response(['customFields' => $fields]),
            self::BASE.'/contacts/search/duplicate*' => Http::response(['contact' => $existingContact]),
            self::BASE.'/contacts/upsert' => Http::response(['new' => true, 'contact' => ['id' => 'c1']], 201),
            self::BASE.'/contacts/c1/tags' => Http::response(['tags' => []], 201),
        ]);
    }

    private function fieldId(string $name): string
    {
        return 'id-'.md5($name);
    }

    private function lastUpsert(): array
    {
        return Http::recorded(fn ($request) => str_ends_with($request->url(), '/contacts/upsert'))->last()[0]->data();
    }

    /** @return array<string, string> custom field name => value */
    private function namedFields(array $body): array
    {
        $names = [];
        foreach (array_keys(GhlFields::definitions()) as $name) {
            $names[$this->fieldId($name)] = $name;
        }

        return collect($body['customFields'])->mapWithKeys(fn ($field) => [$names[$field['id']] => $field['fieldValue']])->all();
    }
}
