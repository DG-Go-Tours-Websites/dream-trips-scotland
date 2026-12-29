@php
    $days = $stats->days;
    $perDay = $stats->perDay();
    $max = max(1, max(array_column($perDay, 'count')));
    $pipeline = $stats->pipeline();
    $pipelineMax = max(1, max($pipeline));
    $inbox = fn (array $query = []) => route('admin.enquiries.index', $query);
    $lists = [
        'Where they came from' => ['Source / medium (latest touch)', $stats->sources()],
        'Campaigns' => ['utm_campaign', $stats->campaigns()],
        'Forms' => ['Which form was used', $stats->forms()],
        'Popular journeys' => ['Enquiries naming a package', $stats->journeys()],
    ];
@endphp
<x-admin::layout title="Dashboard">
    <x-slot:actions>
        <nav class="inline-flex overflow-hidden rounded-full border border-slate-300 bg-white text-sm font-semibold" aria-label="Period">
            @foreach (\App\Admin\DashboardStats::RANGES as $range)
                <a href="{{ route('admin.dashboard', ['days' => $range]) }}" @class(['px-4 py-1.5', 'bg-navy text-white' => $range === $days, 'hover:bg-slate-100' => $range !== $days]) @if ($range === $days) aria-current="true" @endif>{{ $range }} days</a>
            @endforeach
        </nav>
    </x-slot:actions>

    @if ($stats->overdue())
        <section class="mb-4 rounded-lg border border-amber-300 bg-amber-50 px-4 py-3" aria-labelledby="attention">
            <h2 id="attention" class="font-bold">Needs your attention</h2>
            <p class="mt-1 text-sm">
                {{ $stats->overdue() }} new {{ \Illuminate\Support\Str::plural('enquiry', $stats->overdue()) }} {{ $stats->overdue() === 1 ? 'has' : 'have' }} waited more than 24 hours.
                <a class="underline" href="{{ $inbox(['status' => 'new']) }}">Open {{ $stats->overdue() === 1 ? 'it' : 'them' }}</a>
            </p>
        </section>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ $inbox(['from' => $stats->start()->toDateString()]) }}" class="card block hover:border-brand">
            <p class="text-sm text-slate-600">Enquiries, last {{ $days }} days</p>
            <p class="mt-1 text-3xl font-bold">{{ $stats->total() }}</p>
            <p class="mt-1 text-sm text-green-800">+{{ $stats->newInPeriod() }} new</p>
        </a>
        <a href="{{ $inbox(['status' => 'new']) }}" class="card block hover:border-brand">
            <p class="text-sm text-slate-600">New, not yet actioned</p>
            <p class="mt-1 text-3xl font-bold">{{ $stats->newWaiting() }}</p>
            <p class="mt-1 text-sm">Open the inbox &rarr;</p>
        </a>
        <div class="card">
            <p class="text-sm text-slate-600">From Google Ads</p>
            <p class="mt-1 text-3xl font-bold">{{ $stats->fromAds() }}</p>
            <p class="mt-1 text-sm text-slate-600">{{ $stats->percent($stats->fromAds()) }}% of enquiries</p>
        </div>
        <a href="{{ $inbox(['status' => 'won', 'from' => $stats->start()->toDateString()]) }}" class="card block hover:border-brand">
            <p class="text-sm text-slate-600">Won</p>
            <p class="mt-1 text-3xl font-bold">{{ $stats->won() }}</p>
            <p class="mt-1 text-sm text-slate-600">{{ $stats->percent($stats->won()) }}% of enquiries in this period</p>
        </a>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <section class="card lg:col-span-2" aria-labelledby="per-day">
            <h2 id="per-day" class="card-title">Enquiries per day</h2>
            <p class="text-right text-sm text-slate-600">max {{ $max }} / day</p>
            <div class="flex h-44 items-end gap-px border-b border-slate-300 bg-[linear-gradient(to_bottom,#e5eaef_1px,transparent_1px)] bg-[length:100%_25%]" role="img"
                 aria-label="Enquiries per day over the last {{ $days }} days: {{ $stats->total() }} in total, at most {{ $max }} in a day">
                @foreach ($perDay as $day)
                    <div class="flex h-full min-w-px flex-1 items-end" title="{{ $day['date']->format('D j M') }}: {{ $day['count'] }}">
                        <div class="w-full rounded-t-sm bg-navy" style="height: {{ $day['count'] ? max(4, round($day['count'] / $max * 100)) : 0 }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between text-sm text-slate-600">
                <span>{{ $perDay[0]['date']->format('D j M') }}</span>
                <span>{{ end($perDay)['date']->format('D j M') }}</span>
            </div>
        </section>

        <section class="card" aria-labelledby="pipeline">
            <h2 id="pipeline" class="card-title">Pipeline</h2>
            <ul class="space-y-3">
                @foreach ($pipeline as $status => $count)
                    <li>
                        <a href="{{ $inbox(['status' => $status, 'from' => $stats->start()->toDateString()]) }}" class="flex justify-between text-sm hover:underline">
                            <span>{{ \App\Models\Enquiry::STATUSES[$status] }}</span><span>{{ $count }}</span>
                        </a>
                        <div class="mt-1 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-navy" style="width: {{ $count ? max(3, round($count / $pipelineMax * 100)) : 0 }}%"></div></div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($lists as $title => [$hint, $rows])
            <section class="card">
                <h2 class="card-title !mb-0">{{ $title }}</h2>
                <p class="mb-3 text-xs text-slate-500">{{ $hint }}</p>
                @forelse ($rows as $label => $count)
                    <div class="mb-2 text-sm">
                        <div class="flex justify-between gap-2"><span class="break-words">{{ $label }}</span><span class="font-semibold">{{ $count }}</span></div>
                        <div class="mt-1 h-1.5 rounded-full bg-slate-100"><div class="h-1.5 rounded-full bg-amber-500" style="width: {{ round($count / max($rows) * 100) }}%"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Nothing yet.</p>
                @endforelse
            </section>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <section class="card lg:col-span-2" aria-labelledby="recent">
            <div class="flex items-baseline justify-between">
                <h2 id="recent" class="card-title">Recent enquiries</h2>
                <a class="text-sm underline" href="{{ $inbox() }}">View all</a>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>When</th><th>Name</th><th>Form</th><th>Source</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($recent as $enquiry)
                            <tr>
                                <td class="whitespace-nowrap" title="{{ $enquiry->created_at->format('j M Y, H:i') }} UTC">{{ $enquiry->created_at->diffForHumans() }}</td>
                                <td>
                                    <a class="font-semibold text-brand underline" href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->fullName() }}</a>
                                    <span class="block break-all text-xs text-slate-500">{{ $enquiry->email }}</span>
                                </td>
                                <td>{{ $enquiry->package_name ?: $enquiry->form_name }}</td>
                                <td>{{ $enquiry->source }}</td>
                                <td><x-admin::status :value="$enquiry->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5">No enquiries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div>
            <section class="card" aria-labelledby="health">
                <h2 id="health" class="card-title">Site health</h2>
                <ul class="divide-y divide-slate-100 text-sm">
                    @foreach ($health as [$ok, $title, $detail, $fix])
                        <li class="flex gap-3 py-2">
                            <span @class(['mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full text-xs font-bold', 'bg-green-100 text-green-800' => $ok, 'bg-amber-100 text-amber-800' => ! $ok])>
                                <span aria-hidden="true">{{ $ok ? '✓' : '!' }}</span><span class="sr-only">{{ $ok ? 'OK' : 'Needs attention' }}</span>
                            </span>
                            <span>
                                <span @class(['block', 'font-semibold' => ! $ok])>{{ $title }}</span>
                                @unless ($ok)
                                    <span class="block text-slate-600">{{ $detail }} @if (auth()->user()?->isAdmin() || ! in_array($fix, [route('admin.recaptcha.edit'), route('admin.ghl.edit'), route('admin.sheets.edit')], true))<a class="underline" href="{{ $fix }}">Fix</a>@endif</span>
                                @endunless
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
            <section class="mt-4 flex flex-wrap gap-2" aria-label="Quick links">
                <a class="btn" href="{{ route('admin.packages.create') }}">New package</a>
                <a class="btn" href="{{ route('admin.content.index', 'articles') }}">Articles</a>
                <a class="btn" href="/" target="_blank" rel="noopener">View site</a>
                @if (auth()->user()?->isAdmin())
                    <form method="post" action="{{ route('admin.cache.clear') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn" data-confirm="Clear the site's cache? Pages are rebuilt on their next visit, so the first visits may be a little slower.">Clear cache</button>
                    </form>
                @endif
            </section>
        </div>
    </div>
</x-admin::layout>
