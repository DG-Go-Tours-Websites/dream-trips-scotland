@php
    $rows = $report->rows();
    $max = $report->maxVisits();
    $now = $report->current();
    $prev = $report->previous();
    // "+12.5%" / "−8%" / "no earlier month to compare": words and a sign, so colour is never the only clue.
    $change = fn (?float $value) => $value === null ? '—' : ($value > 0 ? '+' : ($value < 0 ? '−' : '')).rtrim(rtrim(number_format(abs($value), 1), '0'), '.').'%';
    $tone = fn (?float $value) => $value === null || $value == 0 ? 'text-slate-600' : ($value > 0 ? 'text-green-800' : 'text-red-800');
@endphp
<x-admin::layout title="Analytics" heading="Visitor analytics">
    <p class="text-slate-600">Visits and unique visitors to the public website for each month, so you can compare months. Counted without cookies, and no address or name is kept.</p>

    @if ($report->isEmpty())
        <div class="card mt-4">
            <p class="font-semibold">No visits have been counted yet.</p>
            <p class="mt-1 text-slate-600">
                @if ($tracking) Counting started when this tab was added. Numbers appear as people visit the website.
                @else Counting is paused. @endif
            </p>
        </div>
    @else
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="card">
                <p class="text-sm text-slate-600">{{ $now['date']->format('F Y') }} so far: visits</p>
                <p class="mt-1 text-3xl font-bold">{{ number_format($now['visits']) }}</p>
                @if ($prev)<p class="mt-1 text-sm {{ $tone($now['visits_change']) }}">{{ $change($now['visits_change']) }} <span class="text-slate-600">on {{ $prev['date']->format('F') }} ({{ number_format($prev['visits']) }})</span></p>@endif
            </div>
            <div class="card">
                <p class="text-sm text-slate-600">{{ $now['date']->format('F Y') }} so far: unique visitors</p>
                <p class="mt-1 text-3xl font-bold">{{ number_format($now['visitors']) }}</p>
                @if ($prev)<p class="mt-1 text-sm {{ $tone($now['visitors_change']) }}">{{ $change($now['visitors_change']) }} <span class="text-slate-600">on {{ $prev['date']->format('F') }} ({{ number_format($prev['visitors']) }})</span></p>@endif
            </div>
            <div class="card">
                <p class="text-sm text-slate-600">{{ $prev ? $prev['date']->format('F Y') : 'Last month' }}: visits</p>
                <p class="mt-1 text-3xl font-bold">{{ $prev ? number_format($prev['visits']) : '—' }}</p>
                @unless ($prev)<p class="mt-1 text-sm text-slate-600">The first full month will show here.</p>@endunless
            </div>
            <div class="card">
                <p class="text-sm text-slate-600">{{ $prev ? $prev['date']->format('F Y') : 'Last month' }}: unique visitors</p>
                <p class="mt-1 text-3xl font-bold">{{ $prev ? number_format($prev['visitors']) : '—' }}</p>
            </div>
        </div>
        @if ($now['visits'] < ($prev['visits'] ?? 0))
            <p class="mt-2 text-sm text-slate-600">{{ $now['date']->format('F') }} is not over, so it usually looks lower than a full month until it ends.</p>
        @endif

        <section class="card mt-4" aria-labelledby="by-month">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 id="by-month" class="card-title !mb-0">Month by month</h2>
                <nav aria-label="Months shown" class="flex gap-1">
                    @foreach (\App\Admin\TrafficReport::RANGES as $range)
                        <a href="{{ route('admin.analytics', ['months' => $range]) }}" class="btn btn-small {{ $report->months === $range ? 'btn-primary' : '' }}" @if ($report->months === $range) aria-current="true" @endif>{{ $range }} months</a>
                    @endforeach
                </nav>
            </div>

            <div class="mt-4 flex h-56 items-end gap-2 border-b border-slate-300 bg-[linear-gradient(to_bottom,#e5eaef_1px,transparent_1px)] bg-[length:100%_25%]" role="img"
                 aria-label="Visits and unique visitors for each of the last {{ $rows->count() }} months. The table below has the numbers.">
                @foreach ($rows as $row)
                    <div class="flex h-full min-w-0 flex-1 items-end justify-center gap-0.5" title="{{ $row['date']->format('F Y') }}{{ $row['partial'] ? ' (so far)' : '' }}: {{ number_format($row['visits']) }} visits, {{ number_format($row['visitors']) }} unique visitors">
                        <div class="w-full max-w-5 rounded-t-sm bg-navy" style="height: {{ $row['visits'] ? max(2, round($row['visits'] / $max * 100)) : 0 }}%"></div>
                        <div class="w-full max-w-5 rounded-t-sm bg-brand" style="height: {{ $row['visitors'] ? max(2, round($row['visitors'] / $max * 100)) : 0 }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-1 flex gap-2 text-xs text-slate-600" aria-hidden="true">
                @foreach ($rows as $row)
                    <span class="min-w-0 flex-1 text-center">{{ $row['date']->format($rows->count() > 12 ? 'M' : 'M y') }}</span>
                @endforeach
            </div>
            <p class="mt-3 flex flex-wrap gap-4 text-sm text-slate-700">
                <span><span class="mr-1 inline-block size-3 rounded-sm bg-navy align-middle"></span>Visits</span>
                <span><span class="mr-1 inline-block size-3 rounded-sm bg-brand align-middle"></span>Unique visitors</span>
                <span class="text-slate-600">Tallest bar: {{ number_format($max) }}</span>
            </p>

            <div class="mt-4 overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Month</th>
                            <th scope="col" class="text-right">Visits</th>
                            <th scope="col" class="text-right">Change</th>
                            <th scope="col" class="text-right">Unique visitors</th>
                            <th scope="col" class="text-right">Change</th>
                            <th scope="col" class="text-right">Page views</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows->reverse() as $row)
                            <tr>
                                <td class="font-semibold">{{ $row['date']->format('F Y') }}@if ($row['partial']) <span class="font-normal text-slate-600">(so far)</span>@endif</td>
                                <td class="text-right tabular-nums">{{ number_format($row['visits']) }}</td>
                                <td class="text-right tabular-nums {{ $tone($row['visits_change']) }}">{{ $change($row['visits_change']) }}</td>
                                <td class="text-right tabular-nums">{{ number_format($row['visitors']) }}</td>
                                <td class="text-right tabular-nums {{ $tone($row['visitors_change']) }}">{{ $change($row['visitors_change']) }}</td>
                                <td class="text-right tabular-nums">{{ number_format($row['page_views']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-2 text-sm text-slate-600">Counting started in {{ $report->since()->format('F Y') }}. Change is against the month before; “—” means there was nothing to compare with. Months follow the site's time zone ({{ config('app.timezone') }}).</p>
        </section>
    @endif

    <section class="card mt-4" aria-labelledby="how">
        <h2 id="how" class="card-title">How it is counted</h2>
        <ul class="list-disc space-y-1 pl-5 text-slate-700">
            <li><strong>Visit:</strong> a person's first page view, or their first one after {{ \App\Support\Analytics\VisitorCounter::VISIT_MINUTES }} minutes of nothing. Looking at five pages in one sitting is one visit.</li>
            <li><strong>Unique visitor:</strong> one browser on one connection, counted once a month. Someone on a phone and a laptop counts twice, and people sharing the same office connection and browser type may count once, so treat it as a close estimate.</li>
            <li><strong>Page views</strong> are every page opened, shown for reference.</li>
            <li><strong>Not counted:</strong> search engine and other robots, you and other signed-in staff, the staff area, and files such as images.</li>
            <li><strong>Privacy:</strong> counting sets no cookies of its own. Each visitor is kept only as a scrambled code that changes every month, never as an address, so it cannot be traced back or followed from one month to the next.</li>
            <li>Counting began when this tab was added, so earlier months are not available.</li>
        </ul>

        @if (auth()->user()->isAdmin())
            <form method="post" action="{{ route('admin.analytics.tracking') }}" class="mt-4 flex flex-wrap items-center gap-3 border-t border-slate-200 pt-4">
                @csrf
                <label class="flex items-center gap-2">
                    <input type="hidden" name="analytics_enabled" value="0">
                    <input type="checkbox" class="size-4" name="analytics_enabled" value="1" @checked($tracking)>
                    <span class="font-semibold">Count visitors</span>
                </label>
                <button type="submit" class="btn btn-small">Save</button>
                <span class="text-sm text-slate-600">Untick to pause counting. Nothing already counted is deleted.</span>
            </form>
        @endif
    </section>
</x-admin::layout>
