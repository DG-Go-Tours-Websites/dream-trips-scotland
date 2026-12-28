<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AdminUser;
use App\Models\Article;
use App\Models\CodeSnippet;
use App\Models\Package;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** The admin Header & Footer tab and the code it adds to public pages. */
class CodeSnippetTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = AdminUser::create(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => 'correct-horse-battery']);
        Page::create(['slug' => 'home', 'title' => 'Home'])->sections()->create(['key' => 'features', 'data' => ['items' => []]]);
        Page::create(['slug' => 'thank-you', 'title' => 'Thank you']);
        Page::create(['slug' => 'self-drive', 'title' => 'Self Drive']);
    }

    private function snippet(array $changes = []): CodeSnippet
    {
        return CodeSnippet::create($changes + ['name' => 'Pixel', 'type' => 'script', 'placement' => 'head', 'code' => 'window.pixel = 1;', 'scope' => 'all', 'is_active' => true]);
    }

    public function test_the_tab_lists_entries_with_their_type_placement_and_reach(): void
    {
        $this->snippet(['name' => 'Facebook pixel']);
        $this->snippet(['name' => 'Chat widget', 'type' => 'html', 'placement' => 'body_end', 'scope' => 'pages', 'pages' => ['/', '/thank-you'], 'is_active' => false]);

        $this->actingAs($this->admin)->get('/admin/header-footer')->assertOk()
            ->assertSeeInOrder(['Facebook pixel', 'Script', 'In &lt;head&gt;', 'Entire website', 'Active'], false)
            ->assertSeeInOrder(['Chat widget', 'HTML', 'End of &lt;body&gt;', '2 pages', 'Paused'], false)
            ->assertSee('Header &amp; Footer', false);
    }

    public function test_an_empty_list_says_so(): void
    {
        $this->actingAs($this->admin)->get('/admin/header-footer')->assertOk()->assertSee('Nothing added yet.');
    }

    public function test_only_admins_can_see_or_change_it(): void
    {
        $editor = AdminUser::create(['name' => 'Ed', 'email' => 'ed@example.com', 'password' => 'correct-horse-battery', 'role' => 'editor']);
        $snippet = $this->snippet();

        $this->actingAs($editor);
        $this->get('/admin/header-footer')->assertForbidden();
        $this->get('/admin/header-footer/create')->assertForbidden();
        $this->post('/admin/header-footer', ['name' => 'x'])->assertForbidden();
        $this->put("/admin/header-footer/{$snippet->id}", ['name' => 'x'])->assertForbidden();
        $this->patch("/admin/header-footer/{$snippet->id}/toggle")->assertForbidden();
        $this->delete("/admin/header-footer/{$snippet->id}")->assertForbidden();
        $this->get('/admin')->assertOk()->assertDontSee('Header &amp; Footer', false);

        $this->assertTrue($snippet->fresh()->is_active);
    }

    public function test_an_admin_can_add_edit_pause_and_delete_code(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/header-footer', [
            'name' => 'Pixel', 'type' => 'script', 'placement' => 'head', 'code' => '<script>fbq(1)</script>', 'scope' => 'all', 'is_active' => '1',
        ])->assertRedirect('/admin/header-footer')->assertSessionHasNoErrors();

        $snippet = CodeSnippet::sole();
        $this->assertSame('<script>fbq(1)</script>', $snippet->code, 'code is stored exactly as typed');
        $this->assertNull($snippet->pages);

        $this->get("/admin/header-footer/{$snippet->id}/edit")->assertOk()->assertSee('fbq(1)', false);

        $this->put("/admin/header-footer/{$snippet->id}", [
            'name' => 'Pixel 2', 'type' => 'html', 'placement' => 'body_end', 'code' => '<p>Hi</p>', 'scope' => 'pages', 'pages' => ['/thank-you', '/thank-you'], 'is_active' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertSame(['/thank-you'], $snippet->fresh()->pages);
        $this->assertSame('body_end', $snippet->fresh()->placement);

        $this->patch("/admin/header-footer/{$snippet->id}/toggle");
        $this->assertFalse($snippet->fresh()->is_active);
        $this->patch("/admin/header-footer/{$snippet->id}/toggle");
        $this->assertTrue($snippet->fresh()->is_active);

        $this->delete("/admin/header-footer/{$snippet->id}")->assertRedirect('/admin/header-footer');
        $this->assertDatabaseCount('code_snippets', 0);
    }

    public function test_the_form_rejects_bad_input(): void
    {
        $this->actingAs($this->admin);
        $good = ['name' => 'Pixel', 'type' => 'script', 'placement' => 'head', 'code' => 'x()', 'scope' => 'all'];

        foreach ([
            'name' => ['name' => ''],
            'code' => ['code' => ''],
            'type' => ['type' => 'php'],
            'placement' => ['placement' => 'footer'],
            'scope' => ['scope' => 'some'],
            'pages' => ['scope' => 'pages', 'pages' => []],
            'pages.0' => ['scope' => 'pages', 'pages' => ['/not-a-real-page']],
        ] as $field => $change) {
            $this->post('/admin/header-footer', $change + $good)->assertSessionHasErrors($field);
        }

        $this->assertDatabaseCount('code_snippets', 0);
    }

    public function test_code_appears_in_its_place_on_public_pages_and_is_not_escaped(): void
    {
        $this->snippet(['name' => 'In head', 'placement' => 'head', 'code' => '<script>var inHead=1;</script>']);
        $this->snippet(['name' => 'Body start', 'type' => 'html', 'placement' => 'body_start', 'code' => '<noscript><iframe src="https://example.com/ns"></iframe></noscript>']);
        $this->snippet(['name' => 'Body end', 'type' => 'html', 'placement' => 'body_end', 'code' => '<div id="chat">Chat</div>']);

        $html = $this->get('/')->assertOk()->getContent();

        $headEnd = strpos($html, '</head>');
        $this->assertLessThan($headEnd, strpos($html, '<script>var inHead=1;</script>'));
        $this->assertStringContainsString('<body>'."\n".'    <!-- Header & Footer: Body start -->', $html);
        $this->assertStringContainsString('<noscript><iframe src="https://example.com/ns"></iframe></noscript>', $html);
        $this->assertGreaterThan(strpos($html, '</main>'), strpos($html, '<div id="chat">Chat</div>'));
        $this->assertLessThan(strpos($html, '</body>'), strpos($html, '<div id="chat">Chat</div>'));
    }

    public function test_scripts_and_styles_without_tags_are_wrapped_and_tagged_code_is_left_alone(): void
    {
        $this->snippet(['name' => 'Bare script', 'code' => 'window.bare = 1;']);
        $this->snippet(['name' => 'Tagged script', 'code' => '<script async src="https://example.com/t.js"></script>']);
        $this->snippet(['name' => 'Bare style', 'type' => 'style', 'code' => '.x { color: red }']);
        $this->snippet(['name' => 'Linked style', 'type' => 'style', 'code' => '<link rel="stylesheet" href="https://example.com/a.css">']);

        $html = $this->get('/')->getContent();

        $this->assertStringContainsString("<script>\nwindow.bare = 1;\n</script>", $html);
        $this->assertStringContainsString('<script async src="https://example.com/t.js"></script>', $html);
        $this->assertStringNotContainsString('<script><script', $html);
        $this->assertStringContainsString("<style>\n.x { color: red }\n</style>", $html);
        $this->assertStringContainsString('<link rel="stylesheet" href="https://example.com/a.css">', $html);
    }

    public function test_code_limited_to_pages_runs_only_there(): void
    {
        Package::create(['slug' => 'big-tour', 'title' => 'Big Tour', 'is_published' => true]);
        Article::create(['slug' => 'a-guide', 'title' => 'A guide', 'is_published' => true]);
        $this->snippet(['name' => 'Thanks only', 'code' => 'window.onlyThanks = 1;', 'scope' => 'pages', 'pages' => ['/thank-you']]);
        $this->snippet(['name' => 'Tour only', 'code' => 'window.onlyTour = 1;', 'scope' => 'pages', 'pages' => ['/package/big-tour']]);
        $this->snippet(['name' => 'Home only', 'code' => 'window.onlyHome = 1;', 'scope' => 'pages', 'pages' => ['/']]);
        $this->snippet(['name' => 'Sitewide', 'code' => 'window.everywhere = 1;']);

        $this->assertPageHas('/', ['onlyHome', 'everywhere'], ['onlyThanks', 'onlyTour']);
        $this->assertPageHas('/thank-you', ['onlyThanks', 'everywhere'], ['onlyHome', 'onlyTour']);
        $this->assertPageHas('/self-drive', ['everywhere'], ['onlyHome', 'onlyThanks', 'onlyTour']);
        $this->assertPageHas('/package/big-tour', ['onlyTour', 'everywhere'], ['onlyHome', 'onlyThanks']);
    }

    private function assertPageHas(string $path, array $present, array $absent): void
    {
        $html = $this->get($path)->assertOk()->getContent();
        foreach ($present as $marker) {
            $this->assertStringContainsString("window.{$marker} = 1;", $html, "{$marker} on {$path}");
        }
        foreach ($absent as $marker) {
            $this->assertStringNotContainsString("window.{$marker} = 1;", $html, "{$marker} on {$path}");
        }
    }

    public function test_paused_code_does_not_run_and_the_admin_area_never_gets_it(): void
    {
        $this->snippet(['name' => 'Paused', 'code' => 'window.paused = 1;', 'is_active' => false]);
        $this->snippet(['name' => 'Live', 'code' => 'window.live = 1;']);

        $this->assertStringNotContainsString('window.paused = 1;', $this->get('/')->getContent());
        $this->assertStringContainsString('window.live = 1;', $this->get('/')->getContent());
        $this->assertStringNotContainsString('window.live = 1;', $this->actingAs($this->admin)->get('/admin')->getContent());
    }

    public function test_a_name_cannot_break_out_of_its_html_comment(): void
    {
        $this->snippet(['name' => 'x --> <script>alert(1)</script>', 'code' => '<b>ok</b>']);
        $this->snippet(['name' => 'y --->  --!> <i>z</i>', 'code' => '<b>ok2</b>']);

        $html = $this->get('/')->getContent();

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        preg_match_all('/<!-- Header & Footer: (.*?) -->/', $html, $labels);
        $this->assertCount(2, $labels[1], 'each name stays inside its own comment');
        foreach ($labels[1] as $label) {
            $this->assertStringNotContainsString('--', $label);
        }
        $this->assertStringContainsString('<b>ok</b>', $html);
    }

    public function test_changes_are_recorded_in_the_history(): void
    {
        $this->actingAs($this->admin)->post('/admin/header-footer', [
            'name' => 'Pixel', 'type' => 'script', 'placement' => 'head', 'code' => 'x()', 'scope' => 'all', 'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $entry = ActivityLog::sole();
        $this->assertSame('created', $entry->action);
        $this->assertSame('Pixel', $entry->subject_label);
        $this->assertSame('Staff', $entry->user_name);
    }

    public function test_a_missing_table_never_breaks_a_public_page(): void
    {
        Schema::drop('code_snippets');

        $this->get('/')->assertOk();
    }
}
