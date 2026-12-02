<?php

namespace Tests\Feature;

use App\Admin\DashboardStats;
use App\Models\AdminUser;
use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The admin dashboard: period numbers, charts, lists and the site health checklist. */
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->actingAs(AdminUser::create(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => 'correct-horse-battery']));
    }

    private function enquiry(array $changes = [], ?string $when = null): Enquiry
    {
        $enquiry = Enquiry::create($changes + [
            'form_name' => 'Hero quiz', 'source' => 'google / cpc', 'first_name' => 'Ada', 'last_name' => 'Lovelace',
            'email' => 'ada@example.com', 'phone' => '+12125550199', 'phone_country' => 'US', 'consent' => true,
            'consent_text' => 'text', 'consent_version' => 'v1', 'consented_at' => now(),
        ]);
        if ($when) {
            $enquiry->forceFill(['created_at' => $when])->save();
        }

        return $enquiry;
    }

    public function test_the_period_defaults_to_30_days_and_only_known_ranges_are_used(): void
    {
        $this->assertSame(30, (new DashboardStats(30))->days);
        $this->assertSame(30, (new DashboardStats(5))->days);
        $this->assertSame(7, (new DashboardStats(7))->days);
        $this->assertSame(90, (new DashboardStats(90))->days);

        $this->get('/admin')->assertOk()->assertSee('Enquiries, last 30 days');
        $this->get('/admin?days=7')->assertSee('Enquiries, last 7 days');
        $this->get('/admin?days=1000')->assertSee('Enquiries, last 30 days');
    }

    public function test_the_numbers_count_only_the_chosen_period(): void
    {
        $this->enquiry(['last_touch' => ['gclid' => 'g1'], 'status' => 'won']);
        $this->enquiry(['last_touch' => ['utm_medium' => 'CPC', 'utm_campaign' => 'spring'], 'package_name' => 'Highland Tour']);
        $this->enquiry(['source' => 'direct', 'form_name' => 'Contact page'], now()->subDays(20)->toDateTimeString());
        $this->enquiry([], now()->subDays(60)->toDateTimeString());

        $week = new DashboardStats(7);
        $this->assertSame(2, $week->total());
        $this->assertSame(2, $week->fromAds());
        $this->assertSame(100, $week->percent($week->fromAds()));
        $this->assertSame(1, $week->won());
        $this->assertSame(1, $week->newInPeriod());

        $month = new DashboardStats(30);
        $this->assertSame(3, $month->total());
        $this->assertSame(['spring' => 1], $month->campaigns());
        $this->assertSame(['Highland Tour' => 1], $month->journeys());
        $this->assertSame(['Hero quiz' => 2, 'Contact page' => 1], $month->forms());
        $this->assertSame(['google / cpc' => 2, 'direct' => 1], $month->sources());

        $this->assertSame(4, (new DashboardStats(90))->total());
        $this->assertSame(3, $month->newWaiting()); // every new enquiry from any date; the won one is not counted
    }

    public function test_the_chart_has_one_bar_per_day_and_the_pipeline_lists_every_status(): void
    {
        $this->enquiry();
        $this->enquiry();
        $this->enquiry([], now()->subDays(3)->toDateTimeString());

        foreach ([7, 30, 90] as $days) {
            $stats = new DashboardStats($days);
            $this->assertCount($days, $stats->perDay());
            $bars = $stats->perDay();
            $this->assertSame(now()->toDateString(), end($bars)['date']->toDateString());
        }

        $perDay = (new DashboardStats(7))->perDay();
        $this->assertSame([0, 0, 0, 1, 0, 0, 2], array_column($perDay, 'count'));
        $this->assertSame(array_keys(Enquiry::STATUSES), array_keys((new DashboardStats(30))->pipeline()));
        $this->get('/admin')->assertSee('max 2 / day')->assertSee('Pipeline');
    }

    public function test_the_banner_appears_only_for_new_enquiries_waiting_over_a_day(): void
    {
        $this->enquiry();
        $this->get('/admin')->assertDontSee('Needs your attention');

        $this->enquiry(['email' => 'old@example.com'], now()->subHours(30)->toDateTimeString());
        $this->enquiry(['email' => 'done@example.com', 'status' => 'contacted'], now()->subHours(40)->toDateTimeString());
        $this->get('/admin')->assertSee('Needs your attention')->assertSee('1 new enquiry has waited more than 24 hours');
    }

    public function test_recent_enquiries_and_empty_lists_render(): void
    {
        $this->get('/admin')->assertOk()->assertSee('No enquiries yet.')->assertSee('Nothing yet.');

        $this->enquiry(['first_name' => 'Grace', 'last_name' => 'Hopper', 'email' => 'grace@example.com']);
        $this->get('/admin')->assertSee('Grace Hopper')->assertSee('grace@example.com')->assertSee(' ago');
    }

    public function test_site_health_lists_what_needs_fixing_with_links(): void
    {
        $page = $this->get('/admin')->assertSee('Site health');
        $page->assertSee('GoHighLevel is off')->assertSee(route('admin.ghl.edit'), false);
        $page->assertSee('Notification email set')->assertSee('Nobody is emailed when an enquiry arrives.');
        $page->assertSee(route('admin.settings.edit'), false);
    }
}
