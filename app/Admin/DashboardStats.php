<?php

namespace App\Admin;

use App\Models\Enquiry;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** The numbers on the admin dashboard for the last N days. Counted in PHP so it behaves the same on every database. */
class DashboardStats
{
    public const RANGES = [7, 30, 90];

    public readonly int $days;

    private Collection $period;

    public function __construct(int $days)
    {
        $this->days = in_array($days, self::RANGES, true) ? $days : 30;
        $this->period = Enquiry::query()
            ->where('created_at', '>=', $this->start())
            ->get(['id', 'created_at', 'status', 'source', 'form_name', 'package_name', 'first_touch', 'last_touch']);
    }

    /** The first day shown: today and the days before it, so a 30 day range is 30 bars. */
    public function start(): CarbonImmutable
    {
        return CarbonImmutable::now()->startOfDay()->subDays($this->days - 1);
    }

    public function total(): int
    {
        return $this->period->count();
    }

    public function newInPeriod(): int
    {
        return $this->period->where('status', 'new')->count();
    }

    /** New enquiries nobody has actioned yet, from any date. */
    public function newWaiting(): int
    {
        return Enquiry::where('status', 'new')->count();
    }

    /** New enquiries that have waited more than 24 hours, from any date. */
    public function overdue(): int
    {
        return Enquiry::where('status', 'new')->where('created_at', '<', now()->subDay())->count();
    }

    /** Came from a Google Ads click: a click id on either touch, or a paid medium. */
    public function fromAds(): int
    {
        return $this->period->filter(function (Enquiry $enquiry) {
            foreach ([$enquiry->first_touch, $enquiry->last_touch] as $touch) {
                if (! is_array($touch)) {
                    continue;
                }
                if (filled($touch['gclid'] ?? null) || filled($touch['gbraid'] ?? null) || filled($touch['wbraid'] ?? null)
                    || in_array(strtolower((string) ($touch['utm_medium'] ?? '')), ['cpc', 'ppc', 'paid', 'paidsearch'], true)) {
                    return true;
                }
            }

            return false;
        })->count();
    }

    public function won(): int
    {
        return $this->period->where('status', 'won')->count();
    }

    public function percent(int $part): int
    {
        return $this->total() ? (int) round($part / $this->total() * 100) : 0;
    }

    /** @return array<int, array{date: CarbonImmutable, count: int}> one entry per day, oldest first */
    public function perDay(): array
    {
        $counts = $this->period->countBy(fn (Enquiry $e) => $e->created_at->toDateString());
        $days = [];
        for ($day = $this->start(), $i = 0; $i < $this->days; $i++, $day = $day->addDay()) {
            $days[] = ['date' => $day, 'count' => $counts[$day->toDateString()] ?? 0];
        }

        return $days;
    }

    /** @return array<string, int> status => count, in pipeline order */
    public function pipeline(): array
    {
        $counts = $this->period->countBy('status');

        return collect(Enquiry::STATUSES)->map(fn ($label, $key) => $counts[$key] ?? 0)->all();
    }

    /** @return array<string, int> */
    public function sources(): array
    {
        return $this->top(fn (Enquiry $e) => $e->source);
    }

    /** @return array<string, int> utm_campaign of the latest touch, else the first */
    public function campaigns(): array
    {
        return $this->top(fn (Enquiry $e) => ($e->last_touch['utm_campaign'] ?? null) ?: ($e->first_touch['utm_campaign'] ?? null));
    }

    /** @return array<string, int> */
    public function forms(): array
    {
        return $this->top(fn (Enquiry $e) => $e->form_name);
    }

    /** @return array<string, int> enquiries that name a package */
    public function journeys(): array
    {
        return $this->top(fn (Enquiry $e) => $e->package_name);
    }

    /** The five most common non-empty values. */
    private function top(callable $value): array
    {
        return $this->period->map($value)->filter(fn ($v) => filled($v))->countBy()->sortDesc()->take(5)->all();
    }
}
