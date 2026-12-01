<x-admin::layout title="Survey">
    <p class="mb-4 text-slate-600">
        Visitors answer these in order, then give their contact details. Hidden questions and options are skipped.
        After adding a question, run <code>php artisan ghl:setup</code> if GoHighLevel is connected.
    </p>

    <ol class="space-y-4">
        @foreach ($steps as $step)
            @php $s = "step{$step->id}"; @endphp
            <li class="card scroll-mt-4" id="step-{{ $step->id }}">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-bold">{{ $loop->iteration }}. {{ $step->question }}
                        @unless ($step->is_active)<span class="badge badge-amber ml-1">Hidden</span>@endunless
                        @if ($step->options->where('is_active', true)->isEmpty())<span class="badge badge-red ml-1">No options: skipped</span>@endif
                    </h2>
                    <div class="flex gap-2">
                        <x-admin::move :action="route('admin.quiz.steps.move', $step)" :label="$step->question" />
                        <form method="post" action="{{ route('admin.quiz.steps.destroy', $step) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-small btn-danger" type="submit" data-confirm="Delete this question and its options?">Delete question</button>
                        </form>
                    </div>
                </div>

                <form method="post" action="{{ route('admin.quiz.steps.update', $step) }}" class="flex flex-wrap items-end gap-3">
                    @csrf @method('PUT')
                    <x-admin::field :name="$s.'[question]'" label="Question" :value="$step->question" required class="min-w-[260px] flex-1" />
                    <x-admin::field :name="$s.'[type]'" label="Answered with" type="select" :options="$types" :value="$step->type" />
                    <x-admin::field :name="$s.'[is_active]'" label="Show" type="checkbox" :value="$step->is_active" />
                    <button class="btn" type="submit">Save question</button>
                </form>

                <details class="mt-4" @if (session('status') || $errors->any()) open @endif>
                    <summary class="font-semibold">Options ({{ $step->options->count() }})</summary>
                    <ul class="mt-3 space-y-3">
                        @foreach ($step->options as $option)
                            @php $o = "option{$option->id}"; @endphp
                            <li class="rounded-md bg-slate-50 p-3">
                                <form method="post" action="{{ route('admin.quiz.options.update', $option) }}" class="flex flex-wrap items-end gap-3">
                                    @csrf @method('PUT')
                                    <x-admin::field :name="$o.'[label]'" label="Text" :value="$option->label" required class="min-w-[200px] flex-1" />
                                    <x-admin::field :name="$o.'[icon]'" label="Icon" type="select" :options="$icons" :value="$option->icon" />
                                    <x-admin::field :name="$o.'[media_id]'" label="Own image (replaces the icon)" type="media" :value="$option->media_id" />
                                    <x-admin::field :name="$o.'[is_active]'" label="Show" type="checkbox" :value="$option->is_active" />
                                    <button class="btn btn-small" type="submit">Save</button>
                                </form>
                                <div class="mt-2 flex gap-2">
                                    <x-admin::move :action="route('admin.quiz.options.move', $option)" :label="$option->label" />
                                    <form method="post" action="{{ route('admin.quiz.options.destroy', $option) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-small btn-danger" type="submit" data-confirm="Delete the option “{{ $option->label }}”?">Delete</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <form method="post" action="{{ route('admin.quiz.options.store', $step) }}" class="mt-3 flex flex-wrap items-end gap-3">
                        @csrf
                        <x-admin::field :name="'new'.$step->id.'[label]'" label="New option" required class="min-w-[200px] flex-1" />
                        <x-admin::field :name="'new'.$step->id.'[icon]'" label="Icon" type="select" :options="$icons" />
                        <button class="btn" type="submit">Add option</button>
                    </form>
                </details>
            </li>
        @endforeach
    </ol>

    <form method="post" action="{{ route('admin.quiz.steps.store') }}" class="card mt-4 flex flex-wrap items-end gap-3">
        @csrf
        <x-admin::field name="new[question]" label="New question" required class="min-w-[260px] flex-1" />
        <x-admin::field name="new[type]" label="Answered with" type="select" :options="$types" />
        <button class="btn btn-primary" type="submit">Add question</button>
    </form>
</x-admin::layout>
