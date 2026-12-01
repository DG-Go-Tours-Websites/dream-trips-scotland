{{-- Up and down buttons for a list ordered by sort_order. --}}
@props(['action', 'label'])
<div class="flex gap-1">
    @foreach (['up' => '↑', 'down' => '↓'] as $direction => $arrow)
        <form method="post" action="{{ $action }}">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-small" name="direction" value="{{ $direction }}" aria-label="Move {{ $label }} {{ $direction }}">{{ $arrow }}</button>
        </form>
    @endforeach
</div>
