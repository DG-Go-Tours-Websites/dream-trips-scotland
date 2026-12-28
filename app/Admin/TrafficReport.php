<?php

namespace App\Admin;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** The admin Analytics tab: visits and unique visitors for each month, and how each compares with the month before. */
class TrafficReport
{
    public const RANGES = [6, 12, 24];

    public readonly int $months;

    /** @var Collection<int, array<string, mixed>> */
    private Collection $rows;

    public function __construct(int $months)
    {
        $this->months = in_array($months, self::RANGES, true) ? $months : 12;
        $this->rows = $this->build();
    }

    /** Oldest first. Months with no recorded traffic between the first record and now are shown as zero. */
    public function rows(): Collection
    {
        return $this->rows->take(-$this->months)->values();
    }

    public function isEmpty(): bool
    {
        return $this->rows->isEmpty();
    }

    /** The month the counting started with, or null. */
    public function since(): ?CarbonImmutable
    {
        return $this->rows->first()['date'] ?? null;
    }

    public function current(): ?array
    {
        return $this->rows->last();
    }

    /** The last complete month. */
    public function previous(): ?array
    {
        return $this->rows->count() > 1 ? $this->rows->get($this->rows->count() - 2) : null;
    }

    public function maxVisits(): int
    {
        return max(1, (int) $this->rows()->max(fn ($row) => max($row['visits'], $row['visitors'])));
    }

    /** Percent change from $before to $now, or null when there was nothing before to compare with. */
    public static function change(int $now, int $before): ?float
    {
        return $before > 0 ? round(($now - $before) / $before * 100, 1) : null;
    }

    private function build(): Collection
    {
        $recorded = DB::table('analytics_months')->orderBy('month')->get()->keyBy('month');
        if ($recorded->isEmpty()) {
            return collect();
        }

        $thisMonth = CarbonImmutable::now()->startOfMonth();
        $cursor = CarbonImmutable::createFromFormat('!Y-m', $recorded->keys()->first())->startOfMonth();
        $rows = collect();
        $before = null;

        for (; $cursor->lte($thisMonth); $cursor = $cursor->addMonthNoOverflow()) {
            $data = $recorded->get($cursor->format('Y-m'));
            $row = [
                'key' => $cursor->format('Y-m'),
                'date' => $cursor,
                'visits' => (int) ($data->visits ?? 0),
                'visitors' => (int) ($data->visitors ?? 0),
                'page_views' => (int) ($data->page_views ?? 0),
                'partial' => $cursor->equalTo($thisMonth),
            ];
            $row['visits_change'] = $before ? self::change($row['visits'], $before['visits']) : null;
            $row['visitors_change'] = $before ? self::change($row['visitors'], $before['visitors']) : null;
            $rows->push($row);
            $before = $row;
        }

        return $rows;
    }
}
