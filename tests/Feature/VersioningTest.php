<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AdminUser;
use App\Models\Enquiry;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Versions, restoring them, the Trash, and who may do what. */
class VersioningTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'correct-horse-battery';

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = AdminUser::create(['name' => 'Morag', 'email' => 'morag@example.com', 'password' => self::PASSWORD]);
        $this->actingAs($this->admin);
    }

    private function form(array $overrides = []): array
    {
        return $overrides + [
            'title' => 'Highland Self Drive', 'slug' => 'highland-self-drive', 'currency' => 'USD', 'review_noun' => 'Reviews',
            'price' => 1500, 'sort_order' => '1', 'is_published' => '1', 'is_featured' => '0', 'noindex' => '0',
            'highlights' => "Castles\nLochs",
            'itinerary' => [['title' => 'Day 1 Edinburgh', 'body' => 'Arrive']],
            'faqs' => [['question' => 'Parking?', 'answer' => 'Yes']],
            'form_complete' => '1',
        ];
    }

    private function package(): Package
    {
        $this->post('/admin/packages', $this->form())->assertSessionHasNoErrors();

        return Package::sole();
    }

    private function last(): ActivityLog
    {
        return ActivityLog::latest('id')->first();
    }

    private function restore(ActivityLog $entry, array $fields, array $extra = [])
    {
        return $this->post("/admin/history/{$entry->id}/restore", $extra + ['version' => 'before', 'fields' => $fields, 'confirm' => '1']);
    }

    public function test_each_change_keeps_a_full_copy_before_and_after(): void
    {
        $package = $this->package();
        $this->assertNull($this->last()->before_state);
        $this->assertSame('Day 1 Edinburgh', $this->last()->after_state['relations']['itinerary'][0]['title']);

        $this->put("/admin/packages/{$package->id}", $this->form(['price' => 1400, 'faqs' => [['question' => 'Parking?', 'answer' => 'Free']]]));
        $entry = $this->last();
        $this->assertSame(['Yes', 'Free'], [$entry->before_state['relations']['faqs'][0]['answer'], $entry->after_state['relations']['faqs'][0]['answer']]);
        $this->assertEquals(1500, $entry->before_state['attributes']['price']);

        $this->put("/admin/packages/{$package->id}", $this->form(['price' => 1400, 'faqs' => [['question' => 'Parking?', 'answer' => 'Free']]]));
        $this->assertSame(2, ActivityLog::count(), 'A save with no changes adds nothing.');
    }

    public function test_chosen_fields_are_restored_and_the_restore_can_be_undone(): void
    {
        $package = $this->package();
        $this->put("/admin/packages/{$package->id}", $this->form([
            'title' => 'Renamed', 'price' => 1400,
            'itinerary' => [['title' => 'Day 1 Glasgow', 'body' => 'Arrive']],
        ]));
        $change = $this->last();

        $this->get("/admin/history/{$change->id}/restore")->assertOk()
            ->assertSee('Day 1 Edinburgh')->assertSee('Day 1 Glasgow')->assertSee('value="itinerary"', false);
        $this->post("/admin/history/{$change->id}/restore", ['version' => 'before', 'fields' => ['title']])->assertSessionHasErrors('confirm');

        $this->restore($change, ['title', 'itinerary'])->assertRedirect(route('admin.history'));
        $package->refresh();
        $this->assertSame(['Highland Self Drive', 1400], [$package->title, (int) $package->price]);
        $this->assertSame(['Day 1 Edinburgh'], $package->itineraryDays()->pluck('title')->all());
        $this->assertSame(['Castles', 'Lochs'], $package->highlights);
        $this->assertSame(['restored', 'Renamed'], [$this->last()->action, $this->last()->before_state['attributes']['title']]);

        // The restore is itself a version.
        $this->restore($this->last(), ['title'])->assertRedirect(route('admin.history'));
        $this->assertSame('Renamed', $package->refresh()->title);
    }

    public function test_restoring_goes_through_validation_and_the_sanitiser(): void
    {
        $page = Page::create(['slug' => 'terms', 'title' => 'Terms', 'body' => '<p>New</p>']);
        $this->put("/admin/pages/{$page->id}", ['title' => 'Terms 2', 'noindex' => '0', 'body' => '<p>Newer</p>', 'form_complete' => '1'])->assertSessionHasNoErrors();
        $change = $this->last();

        // As if an old copy held something unsafe.
        $state = $change->before_state;
        $state['attributes']['body'] = '<p onclick="x()">Old</p><script>alert(1)</script>';
        ActivityLog::query()->toBase()->where('id', $change->id)->update(['before_state' => json_encode($state)]);

        $this->restore($change->fresh(), ['body'])->assertSessionHasNoErrors();
        $this->assertStringNotContainsString('script', $page->refresh()->body);
        $this->assertStringNotContainsString('onclick', $page->body);
        $this->assertStringContainsString('Old', $page->body);

        $state['attributes']['title'] = '';
        ActivityLog::query()->toBase()->where('id', $change->id)->update(['before_state' => json_encode($state)]);
        $this->restore($change->fresh(), ['title'])->assertSessionHasErrors('title');
        $this->assertSame('Terms 2', $page->refresh()->title);
    }

    public function test_a_page_section_can_be_restored(): void
    {
        $page = Page::create(['slug' => 'about-us', 'title' => 'About']);
        $section = $page->sections()->create(['key' => 'story', 'data' => ['type' => 'split', 'heading' => 'Old']]);
        $this->put("/admin/pages/{$page->id}", ['title' => 'About', 'noindex' => '0', 'form_complete' => '1',
            'sections' => [$section->id => ['is_active' => '1', 'data' => ['heading' => 'New']]]]);

        $this->restore($this->last(), ["section:{$section->id}"])->assertSessionHasNoErrors();
        $this->assertSame('Old', $section->refresh()->data['heading']);
    }

    public function test_survey_options_come_back_with_their_question(): void
    {
        $step = QuizStep::create(['key' => 'when', 'question' => 'When?', 'type' => 'tiles']);
        $keep = $step->options()->create(['value' => 'spring', 'label' => 'Spring', 'sort_order' => 1]);
        $extra = $step->options()->create(['value' => 'summer', 'label' => 'Summer', 'sort_order' => 2]);

        $this->delete("/admin/survey/options/{$extra->id}");
        $this->assertSoftDeleted($extra);
        $change = $this->last();
        $this->assertCount(2, $change->before_state['relations']['options']);

        $this->restore($change, ['options'])->assertSessionHasNoErrors();
        $this->assertSame([$keep->id, $extra->id], $step->options()->pluck('id')->all());
    }

    public function test_missing_images_warn_and_a_used_address_asks_for_a_new_one(): void
    {
        $media = Media::create(['alt' => 'Loch', 'directory' => 'media/x', 'variants' => [480], 'width' => 480, 'height' => 300]);
        $this->post('/admin/packages', $this->form(['card_media_id' => $media->id]))->assertSessionHasNoErrors();
        $package = Package::sole();
        $this->put("/admin/packages/{$package->id}", $this->form(['slug' => 'new-address', 'card_media_id' => null]));
        $change = $this->last();
        $media->forceDelete();
        Package::create(['title' => 'Other', 'slug' => 'highland-self-drive']);

        $this->get("/admin/history/{$change->id}/restore")->assertOk()->assertSee('has been deleted')->assertSee('name="new_slug"', false);
        $this->restore($change, ['slug', 'card_media_id'])->assertSessionHasErrors('new_slug');
        $this->assertSame('new-address', $package->refresh()->slug);

        $this->restore($change, ['slug', 'card_media_id'], ['new_slug' => 'highland-again'])->assertSessionHas('error');
        $this->assertSame(['highland-again', null], [$package->refresh()->slug, $package->card_media_id]);
    }

    public function test_a_deleted_item_waits_in_the_trash_and_can_be_restored(): void
    {
        $package = $this->package();
        $this->delete("/admin/packages/{$package->id}");
        $this->assertSoftDeleted($package);
        $this->get('/package/highland-self-drive')->assertNotFound();
        $this->get('/admin/trash')->assertOk()->assertSee('Highland Self Drive');

        $this->post("/admin/trash/packages/{$package->id}")->assertSessionHas('status');
        $this->assertNotSoftDeleted($package);
        $this->assertSame('restored', $this->last()->action);
        $this->assertSame(1, $package->itineraryDays()->count());
    }

    public function test_deleting_for_good_needs_the_password(): void
    {
        $package = $this->package();
        $this->delete("/admin/packages/{$package->id}");

        $this->delete("/admin/trash/packages/{$package->id}")->assertSessionHas('error');
        $this->delete("/admin/trash/packages/{$package->id}", ['password' => 'wrong'])->assertSessionHas('error');
        $this->assertSoftDeleted($package);

        $this->delete("/admin/trash/packages/{$package->id}", ['password' => self::PASSWORD])->assertSessionHas('status');
        $this->assertModelMissing($package);
        $this->assertDatabaseCount('package_itinerary_days', 0);
        $this->assertSame('purged', $this->last()->action);
        $this->assertSame('Highland Self Drive', $this->last()->before_state['attributes']['title']);
    }

    public function test_the_trash_is_emptied_after_sixty_days_but_enquiries_are_not(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('media/old/480.webp', 'x');
        $old = Media::create(['alt' => 'Old', 'directory' => 'media/old', 'width' => 480, 'height' => 300]);
        $recent = Testimonial::create(['name' => 'Recent', 'quote' => 'Lovely']);
        $old->delete();
        $this->travel(61)->days();
        $recent->delete();

        $this->artisan('trash:purge')->assertSuccessful();

        $this->assertModelMissing($old);
        $this->assertSoftDeleted($recent);
        Storage::disk('public')->assertMissing('media/old/480.webp');
        $this->assertSame(['purged', 'System'], [$this->last()->action, $this->last()->user_name]);
        $this->assertNotContains('Illuminate\Database\Eloquent\SoftDeletes', class_uses(Enquiry::class));
    }

    public function test_editors_can_look_but_get_403_on_anything_that_restores(): void
    {
        $package = $this->package();
        $this->put("/admin/packages/{$package->id}", $this->form(['price' => 1400]));
        $change = $this->last();
        $this->delete("/admin/packages/{$package->id}");

        $editor = AdminUser::create(['name' => 'Ed', 'email' => 'ed@example.com', 'password' => self::PASSWORD, 'role' => 'editor']);
        $this->flushSession();
        $this->actingAs($editor);

        $this->get('/admin/history')->assertOk()->assertDontSee('Restore this version');
        $this->get('/admin/trash')->assertOk()->assertDontSee('Delete permanently</summary>', false);
        $this->get("/admin/history/{$change->id}/restore")->assertForbidden();
        $this->restore($change, ['price'])->assertForbidden();
        $this->post("/admin/trash/packages/{$package->id}")->assertForbidden();
        $this->delete("/admin/trash/packages/{$package->id}", ['password' => self::PASSWORD])->assertForbidden();
        $this->post('/admin/trash/passkey-options')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->put("/admin/users/{$editor->id}", ['name' => 'Ed', 'email' => 'ed@example.com', 'role' => 'admin'])->assertForbidden();
    }

    public function test_secrets_never_reach_the_history(): void
    {
        $this->put('/admin/recaptcha', ['recaptcha_site_key' => '6LcSiteKeyForTesting000001', 'recaptcha_secret' => 'verySecretValueForTesting01', 'recaptcha_enabled' => 1]);
        $this->put('/admin/recaptcha', ['recaptcha_site_key' => '6LcSiteKeyForTesting000002', 'recaptcha_secret' => 'anotherSecretForTesting0002', 'recaptcha_enabled' => 1]);
        $this->assertSame(2, ActivityLog::count(), 'A change of secrets alone is still listed.');

        $other = AdminUser::create(['name' => 'Ed', 'email' => 'ed@example.com', 'password' => 'first-long-password-1']);
        $this->put("/admin/users/{$other->id}", ['name' => 'Ed', 'email' => 'ed@example.com', 'password' => 'second-long-password-2', 'password_confirmation' => 'second-long-password-2']);

        $stored = json_encode(ActivityLog::all()->toArray());
        foreach (['verySecret', 'anotherSecret', '6LcSiteKey', 'long-password', $other->refresh()->password] as $secret) {
            $this->assertStringNotContainsString($secret, $stored);
        }
        $this->assertStringContainsString('changed (value hidden)', $stored);
    }

    public function test_a_change_and_its_history_are_saved_together(): void
    {
        $package = $this->package();
        Schema::rename('activity_logs', 'activity_logs_gone');

        $this->put("/admin/packages/{$package->id}", $this->form(['price' => 99]))->assertServerError();
        $this->assertSame(1500, (int) $package->refresh()->price);
    }
}
