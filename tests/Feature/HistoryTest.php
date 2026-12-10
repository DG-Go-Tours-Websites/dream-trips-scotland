<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AdminUser;
use App\Models\Package;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use LogicException;
use Tests\TestCase;

class HistoryTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = AdminUser::create(['name' => 'Morag', 'email' => 'morag@example.com', 'password' => 'correct-horse-battery']);
        $this->actingAs($this->admin);
    }

    private function packageForm(array $overrides = []): array
    {
        return $overrides + [
            'title' => 'Highland Self Drive', 'slug' => 'highland-self-drive', 'currency' => 'USD', 'review_noun' => 'Reviews',
            'price' => 1500, 'sort_order' => '1', 'is_published' => '1', 'is_featured' => '0', 'noindex' => '0',
            'itinerary' => [
                ['title' => 'Day 1 Edinburgh', 'body' => 'Arrive'],
                ['title' => 'Day 2 Stirling', 'body' => 'Castle'],
            ],
            'form_complete' => '1',
        ];
    }

    private function changes(ActivityLog $entry): array
    {
        return collect($entry->changes)->mapWithKeys(fn ($c) => [$c[0] => [$c[1], $c[2]]])->all();
    }

    public function test_the_tab_is_in_the_menu_and_opens(): void
    {
        $this->get('/admin')->assertSee('href="'.route('admin.history').'"', false);
        $this->get('/admin/history')->assertOk()->assertSee('No history matches.');
    }

    public function test_creating_editing_duplicating_and_deleting_a_package_is_recorded(): void
    {
        $this->post('/admin/packages', $this->packageForm())->assertSessionHasNoErrors();
        $package = Package::sole();

        $created = ActivityLog::sole();
        $this->assertSame(['created', 'Package', 'Highland Self Drive', 'Morag', 'morag@example.com', $this->admin->id],
            [$created->action, $created->subject_type, $created->subject_label, $created->user_name, $created->user_email, $created->admin_user_id]);

        // One save is one entry, with the package's own fields and its itinerary days compared.
        $this->put("/admin/packages/{$package->id}", $this->packageForm([
            'price' => 1400,
            'itinerary' => [
                ['title' => 'Day 1 Edinburgh', 'body' => 'Arrive and meet your guide'],
                ['title' => 'Day 2 Stirling', 'body' => 'Castle'],
                ['title' => 'Day 3 Skye', 'body' => 'Bridge'],
            ],
        ]))->assertSessionHasNoErrors();

        $updated = ActivityLog::latest('id')->first();
        $this->assertSame('updated', $updated->action);
        $this->assertSame([
            'Price' => ['1500', '1400'],
            'Itinerary Day 1 › Body' => ['Arrive', 'Arrive and meet your guide'],
            'Itinerary Day 3' => [null, 'Day 3 Skye'],
        ], $this->changes($updated));

        // Saving without changes adds nothing.
        $this->put("/admin/packages/{$package->id}", $this->packageForm([
            'price' => 1400,
            'itinerary' => [
                ['title' => 'Day 1 Edinburgh', 'body' => 'Arrive and meet your guide'],
                ['title' => 'Day 2 Stirling', 'body' => 'Castle'],
                ['title' => 'Day 3 Skye', 'body' => 'Bridge'],
            ],
        ]));
        $this->assertSame(2, ActivityLog::count());

        $this->post("/admin/packages/{$package->id}/duplicate");
        $copy = ActivityLog::latest('id')->first();
        $this->assertSame(['duplicated', 'Package'], [$copy->action, $copy->subject_type]);
        $this->assertStringContainsString('Highland Self Drive', $copy->subject_label);

        $this->patch("/admin/packages/{$package->id}/toggle", ['field' => 'is_published']);
        $this->assertSame(['Is Published' => ['Yes', 'No']], $this->changes(ActivityLog::latest('id')->first()));

        $this->delete("/admin/packages/{$package->id}");
        $deleted = ActivityLog::latest('id')->first();
        $this->assertSame(['deleted', 'Highland Self Drive'], [$deleted->action, $deleted->subject_label]);
        $this->assertSame(5, ActivityLog::count());

        $this->get('/admin/history')->assertOk()
            ->assertSeeInOrder(['Deleted', 'Updated', 'Duplicated', 'Updated', 'Created'])
            ->assertSee('Arrive and meet your guide');
    }

    public function test_page_sections_are_shown_as_changes_to_their_page(): void
    {
        $page = Page::create(['slug' => 'about-us', 'title' => 'About']);
        $section = $page->sections()->create(['key' => 'story', 'data' => ['type' => 'split', 'heading' => 'Old', 'paragraphs' => ['One']]]);

        $this->put("/admin/pages/{$page->id}", [
            'title' => 'About', 'noindex' => '0', 'form_complete' => '1',
            'sections' => [$section->id => ['is_active' => '1', 'data' => ['heading' => 'New', 'paragraphs' => ['One']]]],
        ])->assertSessionHasNoErrors();

        $entry = ActivityLog::sole();
        $this->assertSame(['updated', 'Page', 'About'], [$entry->action, $entry->subject_type, $entry->subject_label]);
        $this->assertArrayHasKey('Page Section “story” › Data › Heading', $this->changes($entry));
        $this->assertSame(['Old', 'New'], $this->changes($entry)['Page Section “story” › Data › Heading']);
    }

    public function test_settings_are_one_entry_and_secrets_are_never_stored(): void
    {
        $this->put('/admin/settings', [
            'brand_name' => 'Brand', 'legal_name' => 'Legal Ltd', 'phone' => '+1 800 555 0100', 'email' => 'a@example.com',
            'default_seo_title' => 'Title', 'default_meta_description' => 'Description',
        ])->assertSessionHasNoErrors();
        $entry = ActivityLog::sole();
        $this->assertSame(['updated', 'Site settings'], [$entry->action, $entry->subject_type]);
        $this->assertSame([null, '+1 800 555 0100'], $this->changes($entry)['Phone']);

        $this->put('/admin/recaptcha', ['recaptcha_site_key' => '6LcSiteKeyForTesting000001', 'recaptcha_secret' => 'verySecretValueForTesting01', 'recaptcha_enabled' => 1]);
        $this->assertSame(2, ActivityLog::count());
        $entry = ActivityLog::latest('id')->first();
        $this->assertSame('reCAPTCHA', $entry->subject_type);
        $this->assertSame([null, 'changed (value hidden)'], $this->changes($entry)['Recaptcha Secret Key']);
        $this->assertStringNotContainsString('verySecretValueForTesting01', json_encode(ActivityLog::all()));
        $this->assertNotNull(Setting::find('recaptcha_secret_key'));
    }

    public function test_ten_entries_are_shown_per_page(): void
    {
        ActivityLog::insert(array_map(fn ($i) => [
            'user_name' => 'Angus', 'action' => 'deleted', 'subject_type' => 'FAQ',
            'subject_label' => sprintf('Item %02d', $i), 'created_at' => sprintf('2026-01-05 10:%02d:00', $i),
        ], range(1, 12)));

        $this->get('/admin/history')->assertSee('Item 12')->assertSee('Item 03')->assertDontSee('Item 02')->assertSee('aria-label="Page 2"', false);
        $this->get('/admin/history?page=2&user=Angus')->assertSee('Item 02')->assertDontSee('Item 03');
    }

    public function test_filters_and_search_narrow_the_list(): void
    {
        $this->post('/admin/packages', $this->packageForm())->assertSessionHasNoErrors();
        ActivityLog::insert([
            'user_name' => 'Angus', 'action' => 'deleted', 'subject_type' => 'Testimonial', 'subject_label' => 'Old review',
            'created_at' => '2026-01-05 10:00:00',
        ]);

        $this->get('/admin/history?user=Angus')->assertSee('Old review')->assertDontSee('Highland Self Drive');
        $this->get('/admin/history?action=created')->assertSee('Highland Self Drive')->assertDontSee('Old review');
        $this->get('/admin/history?type=Testimonial')->assertSee('Old review')->assertDontSee('Highland Self Drive');
        $this->get('/admin/history?from=2026-01-01&to=2026-01-31')->assertSee('Old review')->assertDontSee('Highland Self Drive');
        $this->get('/admin/history?q=highland')->assertSee('Highland Self Drive')->assertDontSee('Old review');
        $this->get('/admin/history?from=nonsense')->assertSessionHasErrors('from');
    }

    public function test_entries_cannot_be_changed_or_removed(): void
    {
        $this->post('/admin/packages', $this->packageForm());
        $entry = ActivityLog::sole();

        $methods = collect(Route::getRoutes()->getRoutes())->filter(fn ($r) => str_contains($r->uri(), 'history'))->flatMap->methods()->unique()->values()->all();
        // The only POST restores a version, which adds an entry.
        $this->assertSame(['GET', 'HEAD', 'POST'], $methods);
        $this->put('/admin/history')->assertStatus(405);
        $this->delete('/admin/history')->assertStatus(405);

        $this->expectException(LogicException::class);
        $entry->delete();
    }

    public function test_visitors_and_public_forms_add_nothing(): void
    {
        auth()->logout();
        $this->get('/admin/history')->assertRedirect(route('admin.login'));
        Page::create(['slug' => 'x', 'title' => 'Made outside the admin']);
        $this->assertSame(0, ActivityLog::count());
    }
}
