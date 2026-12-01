{{-- Coloured label for an enquiry status or a GoHighLevel state. --}}
@props(['value'])
@php
    $labels = \App\Models\Enquiry::STATUSES + ['off' => 'Off', 'pending' => 'Waiting', 'synced' => 'Synced', 'failed' => 'Failed'];
    $colour = ['new' => 'badge-amber', 'contacted' => 'badge-blue', 'quoted' => 'badge-blue', 'won' => 'badge-green', 'synced' => 'badge-green', 'pending' => 'badge-amber', 'failed' => 'badge-red'][$value] ?? '';
@endphp
<span {{ $attributes->class(['badge', $colour]) }}>{{ $labels[$value] ?? $value }}</span>
