<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Enquiry;
use App\Models\Package;
use App\Models\Setting;
use App\Models\TourType;
use App\Services\Sheets\SheetRow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\SendsEnquiries;
use Tests\TestCase;

/** The Google Sheets tab and the row each enquiry adds. The Apps Script web app is always faked. */
class SheetsAdminTest extends TestCase
{
    use RefreshDatabase;
    use SendsEnquiries;

    private const URL = 'https://script.google.com/macros/s/AKfycbTestDeploymentId_123/exec';

    private const SECRET = 'abcdEFGH1234ijklMNOP5678';

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepareEnquiries();
        $this->actingAs(AdminUser::create(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => 'correct-horse-battery']));
    }

    private function connect(bool $on = true): void
    {
        $this->put('/admin/google-sheets', ['sheets_url' => self::URL, 'sheets_secret' => self::SECRET, 'sheets_enabled' => $on ? 1 : 0])->assertSessionHasNoErrors();
        $this->app->forgetScopedInstances();
    }

    /** The sheet script: answers like the real one and remembers what it was sent. */
    private function fakeSheet(array &$sent, bool $ok = true): void
    {
        Http::fake($this->fakeRecaptcha() + [self::URL => function ($request) use (&$sent, $ok) {
            $sent[] = $request->data();

            return Http::response($ok ? ['ok' => true, 'added' => count($request['rows']), 'updated' => 0] : ['ok' => false, 'error' => 'Wrong secret key']);
        }]);
    }

    public function test_the_tab_is_in_the_menu_and_shows_how_to_set_it_up(): void
    {
        $this->get('/admin')->assertSee('Google Sheets');
        $this->get('/admin/google-sheets')->assertOk()->assertSee('Off: not connected yet')
            ->assertSee('Set up your Google Sheet')->assertSee('const SECRET', false)->assertSee('utm_content (first visit)');
    }

    public function test_the_address_and_secret_are_saved_encrypted_and_never_shown(): void
    {
        $this->connect();

        $this->assertSame(self::URL, Crypt::decryptString(Setting::find('sheets_url')->value));
        $this->assertSame(self::SECRET, Crypt::decryptString(Setting::find('sheets_secret')->value));
        $this->get('/admin/google-sheets')->assertSee('On: every enquiry is added to your Google Sheet')
            ->assertSee('5678')->assertDontSee(self::SECRET)->assertDontSee('AKfycbTestDeploymentId_123');

        $this->put('/admin/google-sheets', ['sheets_url' => 'https://example.com/hook', 'sheets_enabled' => 1])->assertSessionHasErrors('sheets_url');
    }

    public function test_a_generated_secret_is_shown_once(): void
    {
        $response = $this->post('/admin/google-sheets/generate')->assertRedirect('/admin/google-sheets');
        $secret = Crypt::decryptString(Setting::find('sheets_secret')->value);

        $this->assertSame(32, strlen($secret));
        $this->followRedirects($response)->assertSee($secret);
        $this->get('/admin/google-sheets')->assertDontSee($secret);
    }

    public function test_every_enquiry_adds_a_row_with_the_utm_values_of_both_visits(): void
    {
        $sent = [];
        $this->connect();
        $this->fakeSheet($sent);

        $this->withCookie('dts_first', $this->touch(['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'spring', 'utm_term' => 'scotland tours', 'utm_content' => 'ad1', 'gclid' => 'g1']))
            ->withCookie('dts_last', $this->touch(['utm_source' => 'newsletter', 'utm_medium' => 'email', 'utm_campaign' => 'december']))
            ->post('/enquiry', $this->enquiryData(['special_request' => '=HYPERLINK("bad")']))->assertRedirect('/thank-you');

        $enquiry = Enquiry::sole();
        $this->assertSame('synced', $enquiry->sheet_status);
        $this->assertCount(1, $sent);
        $this->assertSame(self::SECRET, $sent[0]['secret']);
        $this->assertSame(SheetRow::header(), $sent[0]['header']);

        $row = $sent[0]['rows'][0];
        $this->assertSame((string) $enquiry->id, $row['Enquiry ID']);
        $this->assertSame('google', $row['utm_source (first visit)']);
        $this->assertSame('cpc', $row['utm_medium (first visit)']);
        $this->assertSame('spring', $row['utm_campaign (first visit)']);
        $this->assertSame('scotland tours', $row['utm_term (first visit)']);
        $this->assertSame('ad1', $row['utm_content (first visit)']);
        $this->assertSame('g1', $row['GCLID (first visit)']);
        $this->assertSame('newsletter', $row['utm_source (last visit)']);
        $this->assertSame('december', $row['utm_campaign (last visit)']);
        // A visitor's text never becomes a formula in the sheet.
        $this->assertSame("'=HYPERLINK(\"bad\")", $row['Special request']);
    }

    public function test_a_sheet_problem_is_recorded_and_never_blocks_the_enquiry(): void
    {
        $sent = [];
        $this->connect();
        $this->fakeSheet($sent, ok: false);

        $this->post('/enquiry', $this->enquiryData())->assertRedirect('/thank-you');

        $enquiry = Enquiry::sole();
        $this->assertSame('failed', $enquiry->sheet_status);
        $this->assertStringContainsString('Wrong secret key', $enquiry->sheet_error);
    }

    public function test_while_paused_nothing_is_sent_and_past_enquiries_can_be_caught_up_later(): void
    {
        $sent = [];
        $this->connect(on: false);
        $this->fakeSheet($sent);

        $this->post('/enquiry', $this->enquiryData())->assertRedirect('/thank-you');
        $this->post('/enquiry', $this->enquiryData(['email' => 'second@example.com']))->assertRedirect('/thank-you');
        $this->assertSame(['off'], Enquiry::pluck('sheet_status')->unique()->values()->all());
        $this->assertCount(0, $sent);
        $this->get('/admin/google-sheets')->assertSee('Paused')->assertSee('2 skipped');

        $this->connect(on: true);
        $this->post('/admin/google-sheets/backfill')->assertSessionHas('check', fn ($check) => $check[0] && str_contains($check[1], 'Sent 2 enquiries'));
        $this->assertCount(2, $sent[0]['rows']);
        $this->assertSame(['synced'], Enquiry::pluck('sheet_status')->unique()->values()->all());
    }

    public function test_the_test_row_and_a_single_resend_work(): void
    {
        $sent = [];
        $this->connect();
        $this->fakeSheet($sent);

        $this->post('/admin/google-sheets/test')->assertSessionHas('check', fn ($check) => $check[0] === true);
        $this->assertSame(SheetRow::TABS, array_column($sent[0]['rows'], '_tab'));
        $this->assertSame(['TEST'], array_values(array_unique(array_column($sent[0]['rows'], 'Enquiry ID'))));

        $this->post('/enquiry', $this->enquiryData())->assertRedirect('/thank-you');
        $enquiry = Enquiry::sole();
        $this->post("/admin/enquiries/{$enquiry->id}/sheet")->assertSessionHas('status', 'Sent to the Google Sheet.');
        $this->get("/admin/enquiries/{$enquiry->id}")->assertSee('Send to sheet again');
    }

    public function test_each_form_goes_to_its_own_tab_with_the_same_columns(): void
    {
        $sent = [];
        $this->connect();
        $this->fakeSheet($sent);
        $drive = TourType::create(['name' => 'Self Drive', 'slug' => 'self-drive', 'packages_heading' => 'Self Drive']);
        $chauffeur = TourType::create(['name' => 'Chauffeur Driven', 'slug' => 'private-escorted', 'packages_heading' => 'Chauffeur Driven']);
        $coach = TourType::create(['name' => 'Coach Tours', 'slug' => 'coach-tours', 'packages_heading' => 'Coach Tours']);
        $package = fn (string $slug, TourType $type) => Package::create(['title' => $slug, 'slug' => $slug, 'tour_type_id' => $type->id, 'is_published' => true]);

        $cases = [
            'Main Quiz' => ['uid' => 'quiz', 'form_name' => 'Hero quiz', 'page_url' => url('/self-drive')],
            'Get Quote / Instant Quote' => ['uid' => 'modal', 'form_name' => 'Header quote', 'page_url' => url('/')],
            'Self Drive' => ['uid' => 'modal', 'form_name' => 'Package quote', 'package_id' => $package('glen-drive', $drive)->id],
            'Chauffeur Driven' => ['uid' => 'package', 'form_name' => 'Package page', 'package_id' => $package('glen-chauffeur', $chauffeur)->id],
            'Coach Tour' => ['uid' => 'modal', 'form_name' => 'Coach Tours quote', 'page_url' => url('/scotland-and-ireland')],
        ];
        foreach ($cases as $tab => $fields) {
            $this->post('/enquiry', $this->enquiryData($fields + ['email' => str($tab)->slug().'@example.com']))->assertRedirect('/thank-you');
        }

        // In one test process the app is reused, so earlier after-response jobs can run again: what matters
        // is which tab each enquiry's row was sent to, and that every send carries the same tabs and columns.
        $tabs = [];
        foreach ($sent as $payload) {
            $this->assertSame(SheetRow::TABS, $payload['tabs']);
            $this->assertSame(SheetRow::header(), $payload['header']); // the same columns on every tab
            foreach ($payload['rows'] as $row) {
                $this->assertArrayHasKey('utm_source (first visit)', $row);
                $tabs[$row['Email']] = $row['_tab'];
            }
        }
        foreach (array_keys($cases) as $tab) {
            $this->assertSame($tab, $tabs[str($tab)->slug().'@example.com'] ?? null, $tab);
        }
        // The contact page (no package, not a tour page) is a general quote.
        $this->assertSame('Get Quote / Instant Quote', SheetRow::tab(new Enquiry(['form_name' => 'Contact page', 'page_url' => 'http://localhost/contact-us'])));
    }

    public function test_visitors_cannot_reach_the_tab(): void
    {
        auth()->logout();
        $this->get('/admin/google-sheets')->assertRedirect();
        $this->post('/admin/google-sheets/backfill')->assertRedirect();
        $this->assertNull(Setting::find('sheets_url'));
    }
}
