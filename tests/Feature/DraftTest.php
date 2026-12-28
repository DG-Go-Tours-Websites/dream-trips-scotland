<?php

namespace Tests\Feature;

use App\Http\Middleware\EnforceIdleTimeout;
use App\Models\ActivityLog;
use App\Models\AdminDraft;
use App\Models\AdminUser;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Unsaved changes kept as a draft when the inactivity sign-out ends a session, and restored after signing in. */
class DraftTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;

    private Page $page;

    private string $path;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = AdminUser::create(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => 'correct-horse-battery']);
        $this->page = Page::create(['slug' => 'about-test', 'title' => 'About test']);
        $this->path = "/admin/pages/{$this->page->id}/edit";
    }

    private function signedIn(): static
    {
        return $this->actingAs($this->admin)->withSession([EnforceIdleTimeout::KEY => now()->timestamp]);
    }

    private function save(array $fields = ['title' => 'My unsaved title', 'seo_title' => 'Typed but not saved']): void
    {
        $this->signedIn()->postJson(route('admin.session.draft.store'), $fields + ['path' => $this->path, 'password' => 'hunter2', 'api_token' => 'abc'])
            ->assertOk()->assertJson(['saved' => true]);
    }

    public function test_the_warning_tells_staff_their_changes_are_kept_as_a_draft(): void
    {
        $this->signedIn()->get('/admin/pages')->assertOk()
            ->assertSee('kept automatically as a draft', false)
            ->assertDontSee('will be lost');
    }

    public function test_the_editable_forms_are_marked_for_drafts(): void
    {
        $this->signedIn()->get($this->path)->assertOk()->assertSee('data-draft', false);
    }

    public function test_a_draft_keeps_the_values_but_never_passwords_or_keys(): void
    {
        $this->save();

        $draft = AdminDraft::first();
        $this->assertSame($this->path, $draft->path);
        $this->assertSame('My unsaved title', $draft->fields['title']);
        $this->assertArrayNotHasKey('password', $draft->fields);
        $this->assertArrayNotHasKey('api_token', $draft->fields);
        $this->assertArrayNotHasKey('_token', $draft->fields);
    }

    public function test_saving_again_replaces_the_draft_for_that_page(): void
    {
        $this->save();
        $this->save(['title' => 'Newer title']);

        $this->assertSame(1, AdminDraft::count());
        $this->assertSame('Newer title', AdminDraft::first()->fields['title']);
    }

    public function test_only_addresses_inside_the_staff_area_are_accepted(): void
    {
        foreach (['https://evil.example/admin/x', '//evil.example/admin/', '/about-us', '/admin', '/admin/\\evil', null] as $path) {
            $this->signedIn()->postJson(route('admin.session.draft.store'), ['title' => 'x', 'path' => $path])->assertStatus(422);
        }
        $this->assertSame(0, AdminDraft::count());
    }

    public function test_saving_a_draft_does_not_count_as_activity(): void
    {
        $old = now()->subMinutes(29)->timestamp;
        $this->actingAs($this->admin)->withSession([EnforceIdleTimeout::KEY => $old])
            ->postJson(route('admin.session.draft.store'), ['title' => 'x', 'path' => $this->path])->assertOk();

        $this->assertSame($old, session(EnforceIdleTimeout::KEY));
    }

    public function test_a_draft_is_not_written_to_the_history_log(): void
    {
        $this->save();

        $this->assertSame(0, ActivityLog::count());
    }

    public function test_opening_the_page_refills_the_form_and_offers_to_discard(): void
    {
        $this->save();

        $this->signedIn()->get($this->path)->assertOk()
            ->assertSee('My unsaved title')
            ->assertSee('Typed but not saved')
            ->assertSee('Your unsaved changes were restored.')
            ->assertSee('Discard restored changes');
    }

    public function test_the_restored_values_do_not_leak_into_the_next_page(): void
    {
        $this->save();
        $this->signedIn()->get($this->path)->assertOk();

        $this->get("/admin/pages/{$this->page->id}/edit?other=1")->assertOk()->assertDontSee('My unsaved title');
        $this->assertNull(session('_old_input'));
    }

    public function test_the_page_is_unchanged_when_there_is_no_draft(): void
    {
        $this->signedIn()->get($this->path)->assertOk()->assertDontSee('Your unsaved changes were restored.')->assertSee('About test');
    }

    public function test_another_person_does_not_get_the_draft(): void
    {
        $this->save();
        $other = AdminUser::create(['name' => 'Other', 'email' => 'other@example.com', 'password' => 'correct-horse-battery']);

        $this->flushSession();
        $this->actingAs($other)->withSession([EnforceIdleTimeout::KEY => now()->timestamp])->get($this->path)
            ->assertOk()->assertDontSee('My unsaved title')->assertDontSee('Your unsaved changes were restored.');
    }

    public function test_discarding_removes_the_draft_and_shows_the_saved_page(): void
    {
        $this->save();

        $this->signedIn()->delete(route('admin.session.draft.destroy'), ['path' => $this->path])
            ->assertRedirect($this->path)
            ->assertSessionHas('status');
        $this->assertSame(0, AdminDraft::count());
        $this->signedIn()->get($this->path)->assertDontSee('My unsaved title');
    }

    public function test_the_page_can_drop_the_draft_without_a_redirect(): void
    {
        $this->save();

        $this->signedIn()->postJson(route('admin.session.draft.destroy'), ['_method' => 'DELETE', 'path' => $this->path, 'beacon' => 1])
            ->assertOk()->assertJson(['discarded' => true]);
        $this->assertSame(0, AdminDraft::count());
    }

    public function test_signing_in_after_an_inactivity_sign_out_returns_to_the_page_with_the_draft(): void
    {
        $this->save();
        $this->post(route('admin.logout')); // session gone, as after the timeout

        $this->post(route('admin.login'), ['email' => 'staff@example.com', 'password' => 'correct-horse-battery'])
            ->assertRedirect($this->path);
        $this->get($this->path)->assertSee('My unsaved title');
    }

    public function test_signing_in_without_a_draft_goes_to_the_dashboard(): void
    {
        $this->post(route('admin.login'), ['email' => 'staff@example.com', 'password' => 'correct-horse-battery'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_an_old_draft_does_not_pull_someone_back_to_a_page_days_later(): void
    {
        $this->save();
        AdminDraft::query()->update(['updated_at' => now()->subHours(AdminDraft::RETURN_HOURS + 1)]);

        $this->post(route('admin.login'), ['email' => 'staff@example.com', 'password' => 'correct-horse-battery'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_the_sign_in_message_mentions_the_draft(): void
    {
        $this->save();

        $this->actingAs($this->admin)->withSession([EnforceIdleTimeout::KEY => now()->subMinutes(31)->timestamp])->get('/admin/pages')
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('notice', fn ($m) => str_contains($m, 'saved as a draft and will be restored'));
    }

    public function test_the_sign_in_message_does_not_mention_a_draft_when_there_is_none(): void
    {
        $this->actingAs($this->admin)->withSession([EnforceIdleTimeout::KEY => now()->subMinutes(31)->timestamp])->get('/admin/pages')
            ->assertSessionHas('notice', fn ($m) => ! str_contains($m, 'draft'));
    }

    public function test_drafts_need_signing_in(): void
    {
        $this->postJson(route('admin.session.draft.store'), ['path' => $this->path])->assertUnauthorized();
        $this->deleteJson(route('admin.session.draft.destroy'), ['path' => $this->path])->assertUnauthorized();
    }

    public function test_drafts_nobody_returned_for_are_deleted(): void
    {
        AdminDraft::create(['admin_user_id' => $this->admin->id, 'path' => '/admin/old', 'path_hash' => AdminDraft::hashOf('/admin/old'), 'fields' => []]);
        AdminDraft::query()->update(['updated_at' => now()->subDays(AdminDraft::KEEP_DAYS + 1)]);

        $this->save();

        $this->assertSame(1, AdminDraft::count());
    }
}
