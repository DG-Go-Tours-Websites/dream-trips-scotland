<?php

namespace Tests\Feature;

use App\Admin\TrafficReport;
use App\Http\Middleware\EnforceIdleTimeout;
use App\Models\AdminUser;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** The admin Analytics tab: monthly visits and unique visitors. */
class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0 Safari/537.36';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Page::create(['slug' => 'about-us', 'title' => 'About']);
    }

    /** A page view from a visitor with this address and browser. */
    private function visit(string $ip = '203.0.113.5', string $agent = self::BROWSER, array $headers = [], string $path = '/about-us'): void
    {
        $this->flushSession();
        $this->flushHeaders(); // headers set for one request would otherwise stay for the next
        $this->app->forgetScopedInstances(); // as in a new request: settings are read again
        $this->withServerVariables(['REMOTE_ADDR' => $ip])->withHeaders(['User-Agent' => $agent] + $headers)->get($path);
    }

    private function month(?string $key = null): ?object
    {
        return DB::table('analytics_months')->where('month', $key ?? now()->format('Y-m'))->first();
    }

    private function admin(string $role = 'admin'): AdminUser
    {
        return AdminUser::create(['name' => ucfirst($role), 'email' => $role.'@example.com', 'password' => 'correct-horse-battery', 'role' => $role]);
    }

    private function signedIn(AdminUser $user): static
    {
        return $this->actingAs($user)->withSession([EnforceIdleTimeout::KEY => now()->timestamp]);
    }

    public function test_a_page_view_counts_a_visit_a_visitor_and_a_page_view(): void
    {
        $this->visit();

        $month = $this->month();
        $this->assertSame([1, 1, 1], [(int) $month->visits, (int) $month->visitors, (int) $month->page_views]);
    }

    public function test_pages_in_one_sitting_are_one_visit_and_a_return_after_a_break_is_a_second_visit(): void
    {
        $this->visit();
        $this->visit();
        $this->assertSame([1, 1, 2], [(int) $this->month()->visits, (int) $this->month()->visitors, (int) $this->month()->page_views]);

        $this->travel(29)->minutes();
        $this->visit();
        $this->assertSame(1, (int) $this->month()->visits);

        $this->travel(31)->minutes();
        $this->visit();
        $this->assertSame([2, 1, 4], [(int) $this->month()->visits, (int) $this->month()->visitors, (int) $this->month()->page_views]);
    }

    public function test_different_people_are_different_visitors(): void
    {
        $this->visit('203.0.113.5');
        $this->visit('203.0.113.6');
        $this->visit('203.0.113.5', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Safari/604.1');

        $this->assertSame([3, 3], [(int) $this->month()->visits, (int) $this->month()->visitors]);
    }

    public function test_a_visitor_is_counted_again_in_a_new_month_but_not_followed_between_months(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 20));
        $this->visit();
        $this->travelTo(now()->setDate(2026, 12, 3));
        $this->visit();

        $this->assertSame(1, (int) $this->month('2026-11')->visitors);
        $this->assertSame(1, (int) $this->month('2026-12')->visitors);
        $hashes = DB::table('analytics_visitors')->pluck('visitor');
        $this->assertCount(2, $hashes->unique());
    }

    public function test_no_address_or_browser_is_stored(): void
    {
        $this->visit('203.0.113.77');

        $stored = json_encode(DB::table('analytics_visitors')->get()).json_encode(DB::table('analytics_months')->get());
        $this->assertStringNotContainsString('203.0.113.77', $stored);
        $this->assertStringNotContainsString('Mozilla', $stored);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', DB::table('analytics_visitors')->value('visitor'));
    }

    public function test_robots_are_not_counted(): void
    {
        foreach (['Googlebot/2.1 (+http://www.google.com/bot.html)', 'Mozilla/5.0 (compatible; bingbot/2.0)', 'curl/8.4.0', 'HeadlessChrome/120', 'Chrome-Lighthouse', 'python-requests/2.31', ''] as $agent) {
            $this->visit('203.0.113.9', $agent);
        }

        $this->assertNull($this->month());
    }

    public function test_signed_in_staff_are_not_counted(): void
    {
        $this->signedIn($this->admin())->withHeaders(['User-Agent' => self::BROWSER])->get('/about-us')->assertOk();

        $this->assertNull($this->month());
    }

    public function test_only_real_page_loads_are_counted(): void
    {
        $this->visit(path: '/sitemap.xml');
        $this->visit(path: '/no-such-page');
        $this->visit(headers: ['Sec-Fetch-Dest' => 'iframe']);
        $this->visit(headers: ['Sec-Purpose' => 'prefetch']);
        $this->visit(headers: ['X-Requested-With' => 'XMLHttpRequest']);
        $this->post('/about-us');
        $this->assertNull($this->month());

        $this->visit(headers: ['Sec-Fetch-Dest' => 'document']);
        $this->assertSame(1, (int) $this->month()->visits);
    }

    public function test_the_staff_area_is_not_counted(): void
    {
        $this->visit(path: '/admin/login');

        $this->assertNull($this->month());
    }

    public function test_pausing_stops_counting_and_keeps_what_was_counted(): void
    {
        $this->visit();
        Setting::updateOrCreate(['key' => 'analytics_enabled'], ['value' => '0']);
        $this->visit('203.0.113.50');

        $this->assertSame([1, 1], [(int) $this->month()->visits, (int) $this->month()->visitors]);
    }

    public function test_a_failure_while_counting_never_breaks_the_page(): void
    {
        Schema::drop('analytics_visitors');

        $this->visit();
        $this->get('/about-us')->assertOk();
    }

    public function test_the_report_fills_empty_months_and_compares_each_with_the_one_before(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 15));
        DB::table('analytics_months')->insert([
            ['month' => '2026-09', 'visits' => 100, 'visitors' => 80, 'page_views' => 300],
            ['month' => '2026-11', 'visits' => 150, 'visitors' => 60, 'page_views' => 400],
            ['month' => '2026-12', 'visits' => 30, 'visitors' => 20, 'page_views' => 90],
        ]);

        $rows = (new TrafficReport(6))->rows()->keyBy('key');

        $this->assertSame(['2026-09', '2026-10', '2026-11', '2026-12'], $rows->keys()->all());
        $this->assertSame(0, $rows['2026-10']['visits']);
        $this->assertNull($rows['2026-09']['visits_change']);
        $this->assertSame(-100.0, $rows['2026-10']['visits_change']);
        $this->assertNull($rows['2026-11']['visits_change']); // October had none to compare with
        $this->assertSame(-80.0, $rows['2026-12']['visits_change']);
        $this->assertSame(-66.7, $rows['2026-12']['visitors_change']);
        $this->assertTrue($rows['2026-12']['partial']);
        $this->assertFalse($rows['2026-11']['partial']);
    }

    public function test_the_report_shows_only_the_months_asked_for(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 15));
        DB::table('analytics_months')->insert(['month' => '2025-01', 'visits' => 5, 'visitors' => 4, 'page_views' => 6]);

        $this->assertCount(6, (new TrafficReport(6))->rows());
        $this->assertCount(12, (new TrafficReport(99))->rows()); // an unknown range falls back to 12
        $this->assertCount(24, (new TrafficReport(24))->rows());
    }

    public function test_the_tab_shows_each_month_with_its_change(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 15));
        DB::table('analytics_months')->insert([
            ['month' => '2026-11', 'visits' => 200, 'visitors' => 150, 'page_views' => 500],
            ['month' => '2026-12', 'visits' => 250, 'visitors' => 120, 'page_views' => 600],
        ]);

        $this->signedIn($this->admin())->get(route('admin.analytics'))->assertOk()
            ->assertSee('December 2026')->assertSee('November 2026')
            ->assertSee('+25%')->assertSee('−20%')->assertSee('(so far)')
            ->assertSee('Unique visitors')->assertSee('Count visitors');
    }

    public function test_the_tab_explains_itself_before_anything_is_counted(): void
    {
        $this->signedIn($this->admin())->get(route('admin.analytics'))->assertOk()->assertSee('No visits have been counted yet.');
    }

    public function test_editors_can_look_but_not_pause_counting(): void
    {
        $editor = $this->admin('editor');

        $this->signedIn($editor)->get(route('admin.analytics'))->assertOk()->assertDontSee('Count visitors');
        $this->signedIn($editor)->post(route('admin.analytics.tracking'), ['analytics_enabled' => 0])->assertForbidden();
    }

    public function test_an_admin_can_pause_and_resume(): void
    {
        $admin = $this->admin();

        $this->signedIn($admin)->post(route('admin.analytics.tracking'), ['analytics_enabled' => 0])->assertSessionHas('status');
        $this->assertSame('0', Setting::find('analytics_enabled')->value);

        $this->signedIn($admin)->post(route('admin.analytics.tracking'), ['analytics_enabled' => 1]);
        $this->assertSame('1', Setting::find('analytics_enabled')->value);
    }

    public function test_the_tab_needs_signing_in(): void
    {
        $this->get(route('admin.analytics'))->assertRedirect(route('admin.login'));
    }
}
