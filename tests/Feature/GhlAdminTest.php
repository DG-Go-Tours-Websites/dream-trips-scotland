<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Enquiry;
use App\Models\QuizStep;
use App\Models\Setting;
use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlFields;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\Concerns\SendsEnquiries;
use Tests\TestCase;

/** The GoHighLevel tab of the admin. Every request to GoHighLevel is faked; none leaves the machine. */
class GhlAdminTest extends TestCase
{
    use RefreshDatabase;
    use SendsEnquiries;

    private const BASE = 'https://services.leadconnectorhq.com';

    private const LOCATION = 'RyjQKauOfKuJZ8YeEyPJ';

    private const TOKEN = 'pit-0123456789-abcdef-0123456789-6c46';

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepareEnquiries();
        QuizStep::create(['key' => 'season', 'question' => 'When?'])->options()->create(['label' => 'Summer', 'value' => 'Summer']);
        $this->actingAs(AdminUser::create(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => 'correct-horse-battery']));
    }

    private function save(array $fields)
    {
        $response = $this->put('/admin/gohighlevel', $fields);
        $this->app->forgetScopedInstances();

        return $response;
    }

    private function saveCredentials(array $more = []): void
    {
        $this->save(['ghl_location_id' => self::LOCATION, 'ghl_api_token' => self::TOKEN, 'ghl_enabled' => 1] + $more)->assertSessionHasNoErrors();
    }

    public function test_the_tab_is_in_the_menu_and_opens_off(): void
    {
        $this->get('/admin')->assertSee('GHL Integration');
        $this->get('/admin/gohighlevel')->assertOk()->assertSee('Off: no credentials')->assertSee('Which permissions does the token need?');
    }

    public function test_credentials_are_saved_the_token_is_encrypted_and_never_shown(): void
    {
        $this->saveCredentials();

        $stored = Setting::find('ghl_api_token')->value;
        $this->assertNotSame(self::TOKEN, $stored);
        $this->assertSame(self::TOKEN, Crypt::decryptString($stored));

        $page = $this->get('/admin/gohighlevel');
        $page->assertSee('On: enquiries are sent to GoHighLevel')->assertSee(self::LOCATION)->assertSee('6c46');
        $page->assertDontSee(self::TOKEN)->assertDontSee($stored);
    }

    public function test_both_values_must_be_given_together_and_must_look_right(): void
    {
        $this->save(['ghl_location_id' => self::LOCATION, 'ghl_enabled' => 1])->assertSessionHasErrors('ghl_api_token');
        $this->save(['ghl_api_token' => self::TOKEN, 'ghl_enabled' => 1])->assertSessionHasErrors('ghl_api_token');
        $this->save(['ghl_location_id' => 'a b', 'ghl_api_token' => self::TOKEN])->assertSessionHasErrors('ghl_location_id');
        $this->save(['ghl_location_id' => self::LOCATION, 'ghl_api_token' => 'has spaces in it right here'])->assertSessionHasErrors('ghl_api_token');
        $this->assertNull(Setting::find('ghl_api_token'));
    }

    public function test_a_blank_token_keeps_the_saved_one_and_it_can_be_removed(): void
    {
        $this->saveCredentials();
        $stored = Setting::find('ghl_api_token')->value;

        $this->save(['ghl_location_id' => self::LOCATION, 'ghl_enabled' => 1])->assertSessionHasNoErrors();
        $this->assertSame($stored, Setting::find('ghl_api_token')->value);

        $this->save(['ghl_location_id' => self::LOCATION, 'forget_token' => 1, 'ghl_enabled' => 1])->assertSessionHasErrors('ghl_api_token');
        $this->save(['forget_token' => 1, 'ghl_enabled' => 1])->assertSessionHasNoErrors();
        $this->assertNull(Setting::find('ghl_api_token'));
        $this->get('/admin/gohighlevel')->assertSee('Off: no credentials');
    }

    public function test_enquiries_are_sent_with_the_saved_credentials_and_not_while_paused(): void
    {
        $this->saveCredentials();
        $fields = array_map(fn ($name) => ['id' => 'f-'.md5($name), 'name' => $name], array_keys(GhlFields::definitions()));
        Http::fake($this->fakeRecaptcha() + [
            self::BASE.'/locations/'.self::LOCATION.'/customFields' => Http::response(['customFields' => $fields]),
            self::BASE.'/contacts/search/duplicate*' => Http::response(['contact' => null]),
            self::BASE.'/contacts/upsert' => Http::response(['contact' => ['id' => 'c1']]),
            self::BASE.'/contacts/c1/tags' => Http::response([]),
        ]);

        $this->post('/enquiry', $this->enquiryData())->assertRedirect('/thank-you');
        $this->assertSame('synced', Enquiry::sole()->ghl_status);
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer '.self::TOKEN) && ($request['locationId'] ?? self::LOCATION) === self::LOCATION);

        $this->save(['ghl_location_id' => self::LOCATION, 'ghl_enabled' => 0]);
        $this->get('/admin/gohighlevel')->assertSee('Paused: enquiries are not being sent');
        $this->get('/admin')->assertSee('GoHighLevel is paused');

        $this->post('/enquiry', $this->enquiryData(['email' => 'second@example.com']))->assertRedirect('/thank-you');
        $this->assertDatabaseCount('enquiries', 2);
        $this->assertSame('off', Enquiry::latest('id')->first()->ghl_status);
    }

    public function test_the_connection_test_reports_what_it_finds_and_creates_nothing(): void
    {
        $this->saveCredentials();
        $all = array_keys(GhlFields::definitions());
        $existing = array_map(fn ($name) => ['id' => 'f-'.md5($name), 'name' => $name], array_slice($all, 1));
        Http::fake([
            self::BASE.'/locations/'.self::LOCATION => Http::response(['location' => ['name' => 'Dream Trips']]),
            self::BASE.'/locations/'.self::LOCATION.'/customFields' => Http::response(['customFields' => $existing]),
            self::BASE.'/contacts/search/duplicate*' => Http::response(['contact' => null]),
        ]);

        $this->post('/admin/gohighlevel/test')->assertSessionHas('check', function ($check) {
            $lines = implode(' ', array_column($check[2], 1));

            return $check[0] === true && str_contains($lines, (count(GhlFields::definitions()) - 1).' of ')
                && str_contains($lines, 'Contacts can be searched') && str_contains($lines, 'Sub-account: Dream Trips');
        });
        Http::assertNotSent(fn ($request) => $request->method() !== 'GET');
    }

    public function test_the_connection_test_explains_a_rejected_token_without_revealing_it(): void
    {
        $this->saveCredentials();
        Http::fake([self::BASE.'/*' => Http::response(['message' => 'Invalid JWT'], 401)]);

        $this->post('/admin/gohighlevel/test')->assertSessionHas('check', function ($check) {
            $lines = implode(' ', array_column($check[2], 1));

            return $check[0] === false && str_contains($lines, 'not a Private Integration token') && str_contains($lines, 'GoHighLevel said: "Invalid JWT"')
                && ! str_contains($lines, self::TOKEN);
        });
        $this->get('/admin/gohighlevel')->assertSee('not a Private Integration token')->assertDontSee(self::TOKEN);
    }

    public function test_the_connection_test_names_a_missing_permission_and_does_not_need_the_optional_one(): void
    {
        $this->saveCredentials();
        $fields = array_map(fn ($name) => ['id' => 'f-'.md5($name), 'name' => $name], array_keys(GhlFields::definitions()));
        $scope = Http::response(['statusCode' => 401, 'message' => 'The token is not authorized for this scope.'], 401);
        Http::fake([
            self::BASE.'/locations/'.self::LOCATION.'/customFields' => Http::response(['customFields' => $fields]),
            self::BASE.'/contacts/search/duplicate*' => Http::response(['contact' => null]),
            self::BASE.'/locations/'.self::LOCATION => $scope,
        ]);

        // Only the optional sub-account name is refused: enquiries still work, so the test passes and names the permission.
        $this->post('/admin/gohighlevel/test')->assertSessionHas('check', function ($check) {
            $lines = implode(' ', array_column($check[2], 1));

            return $check[0] === true && str_contains($lines, 'missing the locations.readonly permission');
        });
    }

    public function test_the_connection_test_fails_when_a_permission_enquiries_need_is_missing(): void
    {
        $this->saveCredentials();
        Http::fake([self::BASE.'/*' => Http::response(['statusCode' => 401, 'message' => 'The token is not authorized for this scope.'], 401)]);

        $this->post('/admin/gohighlevel/test')->assertSessionHas('check', fn ($check) => $check[0] === false
            && str_contains(implode(' ', array_column($check[2], 1)), 'missing the contacts.readonly permission'));
    }

    public function test_the_connection_test_needs_credentials(): void
    {
        $this->post('/admin/gohighlevel/test')->assertSessionHas('check', fn ($check) => $check[0] === false);
        $this->post('/admin/gohighlevel/fields')->assertSessionHas('check', fn ($check) => $check[0] === false);
        Http::assertNothingSent();
    }

    public function test_missing_custom_fields_are_created_once(): void
    {
        $this->saveCredentials();
        $all = array_keys(GhlFields::definitions());
        $existing = array_map(fn ($name) => ['id' => 'f-'.md5($name), 'name' => $name], array_slice($all, 2));
        Http::fake([self::BASE.'/locations/'.self::LOCATION.'/customFields' => fn ($request) => $request->method() === 'GET'
            ? Http::response(['customFields' => $existing])
            : Http::response(['customField' => ['id' => 'new', 'name' => $request['name']]], 201)]);

        $this->post('/admin/gohighlevel/fields')->assertSessionHas('check', fn ($check) => str_starts_with($check[1], 'Created 2 custom field(s).'));
        $created = Http::recorded(fn ($request) => $request->method() === 'POST')->map(fn ($pair) => $pair[0]['name'])->all();
        $this->assertSame(array_slice($all, 0, 2), array_values($created));
    }

    public function test_existing_fields_are_reused_by_name_or_key_and_a_clash_does_not_stop_the_rest(): void
    {
        $this->saveCredentials();
        $all = array_keys(GhlFields::definitions());
        // GoHighLevel already holds "special request" (other capitals) and a field whose key matches "Group Size".
        $existing = [
            ['id' => 'own-1', 'name' => 'special request', 'fieldKey' => 'contact.special_request'],
            ['id' => 'own-2', 'name' => 'Party size', 'fieldKey' => 'contact.group_size'],
        ];
        $created = [];
        Http::fake([self::BASE.'/locations/'.self::LOCATION.'/customFields' => function ($request) use (&$existing, &$created) {
            if ($request->method() === 'GET') {
                return Http::response(['customFields' => $existing]);
            }
            if ($request['name'] === 'Nights') {
                return Http::response(['message' => 'contact.nights already exists. Please input a different name or fieldKey.'], 400);
            }
            $created[] = $request['name'];
            $existing[] = ['id' => 'new-'.count($created), 'name' => $request['name'], 'fieldKey' => 'contact.'.Str::slug($request['name'], '_')];

            return Http::response(['customField' => end($existing)], 201);
        }]);

        $this->post('/admin/gohighlevel/fields')->assertSessionHas('check', function ($check) use ($all) {
            $problems = implode(' ', array_column($check[2], 1));

            return $check[0] === false && str_contains($check[1], 'Created '.(count($all) - 3).' custom field(s)')
                && str_contains($check[1], 'missing: Nights') && str_contains($problems, 'Nights: A custom field with this name or key already exists')
                && ! str_contains($problems, 'Location ID');
        });

        // The two existing fields were reused, not created again.
        $this->assertNotContains(GhlFields::SPECIAL_REQUEST, $created);
        $this->assertNotContains(GhlFields::GROUP_SIZE, $created);
        $ids = app(GhlClient::class)->fieldIds();
        $this->assertSame('own-1', $ids[GhlFields::SPECIAL_REQUEST]);
        $this->assertSame('own-2', $ids[GhlFields::GROUP_SIZE]);
    }

    public function test_visitors_cannot_reach_the_tab(): void
    {
        auth()->logout();
        $this->get('/admin/gohighlevel')->assertRedirect();
        $this->put('/admin/gohighlevel', ['ghl_enabled' => 0])->assertRedirect();
        $this->post('/admin/gohighlevel/test')->assertRedirect();
        $this->assertNull(Setting::find('ghl_enabled'));
    }
}
