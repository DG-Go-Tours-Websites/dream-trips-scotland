<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Enquiry;
use App\Models\QuizStep;
use App\Models\Setting;
use App\Services\Ghl\GhlFields;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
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
        ]);

        $this->post('/admin/gohighlevel/test')->assertSessionHas('check', fn ($check) => $check[0] === true && str_contains($check[1], 'Connected to Dream Trips') && str_contains($check[1], '1 of '));
        Http::assertNotSent(fn ($request) => $request->method() !== 'GET');
    }

    public function test_the_connection_test_explains_a_rejected_token_without_revealing_it(): void
    {
        $this->saveCredentials();
        Http::fake([self::BASE.'/*' => Http::response(['message' => 'Unauthorized'], 401)]);

        $this->post('/admin/gohighlevel/test')->assertSessionHas('check', fn ($check) => $check[0] === false && str_contains($check[1], 'rejected the token') && ! str_contains($check[1], self::TOKEN));
        $this->get('/admin/gohighlevel')->assertSee('rejected the token')->assertDontSee(self::TOKEN);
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

        $this->post('/admin/gohighlevel/fields')->assertSessionHas('check', [true, 'Created 2 custom field(s) in GoHighLevel.']);
        $created = Http::recorded(fn ($request) => $request->method() === 'POST')->map(fn ($pair) => $pair[0]['name'])->all();
        $this->assertSame(array_slice($all, 0, 2), array_values($created));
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
