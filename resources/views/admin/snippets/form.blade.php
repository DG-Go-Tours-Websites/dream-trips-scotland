@php
    $editing = $snippet->exists;
    $scope = old('scope', $snippet->scope);
    $chosen = (array) old('pages', $snippet->pages ?? []);
@endphp
<x-admin::layout :title="$editing ? 'Edit code' : 'Add code'">
    <x-slot:actions><a class="btn" href="{{ route('admin.snippets.index') }}">Back to list</a></x-slot:actions>

    <form method="post" action="{{ $editing ? route('admin.snippets.update', $snippet) : route('admin.snippets.store') }}" class="card space-y-5" x-data="{ scope: @js($scope) }" data-draft>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="rounded-md border border-amber-300 bg-amber-50 p-3 text-sm text-amber-900" role="note">
            This code runs in every visitor's browser exactly as you type it, so only paste code from sources you trust. It runs whatever cookie choice a visitor made:
            for tracking that sets cookies, add it in Google Tag Manager instead (it follows the cookie banner). A mistake here can break public pages: use <strong>Paused</strong> to switch an entry off at once.
        </div>

        <x-admin::field name="name" label="Name" :value="$snippet->name" required help="Only you see this, for example “Facebook pixel” or “Live chat widget”." />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin::field name="type" label="Type" type="select" :options="\App\Models\CodeSnippet::TYPES" :value="$snippet->type"
                            help="Script and Style code pasted without its <script> or <style> tags is wrapped for you. HTML and code that already has tags is added as it is." />
            <x-admin::field name="placement" label="Placement" type="select" :options="\App\Models\CodeSnippet::PLACEMENTS" :value="$snippet->placement"
                            help="In <head> suits most tracking code and styles. Start of <body> suits Tag Manager’s noscript box. End of <body> suits chat widgets." />
        </div>

        <div>
            <label class="label" for="f-code">Code <span class="text-danger" aria-hidden="true">*</span></label>
            <textarea class="input font-mono text-sm" id="f-code" name="code" rows="14" required spellcheck="false" autocomplete="off" autocapitalize="off"
                      @if ($errors->has('code')) aria-invalid="true" @endif>{{ old('code', $snippet->code) }}</textarea>
            @error('code')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
        </div>

        <fieldset>
            <legend class="label">Runs on</legend>
            <div class="flex flex-wrap gap-x-6 gap-y-2">
                <label class="flex items-center gap-2"><input type="radio" class="size-4" name="scope" value="all" x-model="scope" @checked($scope === 'all')> Entire website</label>
                <label class="flex items-center gap-2"><input type="radio" class="size-4" name="scope" value="pages" x-model="scope" @checked($scope === 'pages')> Only specific pages</label>
            </div>
            @error('scope')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror

            <div class="mt-3 space-y-3" x-show="scope === 'pages'" x-cloak>
                @foreach ($groups as $group => $addresses)
                    <div class="rounded-md border border-slate-200 p-3" x-data x-ref="group{{ $loop->index }}">
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <p class="font-semibold">{{ $group }}</p>
                            <p class="flex gap-3 text-sm">
                                <button type="button" class="text-brand underline" @click="$root.querySelectorAll('input[type=checkbox]').forEach(box => box.checked = true)">Select all</button>
                                <button type="button" class="text-brand underline" @click="$root.querySelectorAll('input[type=checkbox]').forEach(box => box.checked = false)">Clear</button>
                            </p>
                        </div>
                        <div class="grid max-h-64 gap-x-6 gap-y-1 overflow-y-auto sm:grid-cols-2">
                            @foreach ($addresses as $address => $name)
                                <label class="flex items-start gap-2">
                                    <input type="checkbox" class="mt-0.5 size-4 shrink-0" name="pages[]" value="{{ $address }}" @checked(in_array($address, $chosen, true))>
                                    <span>{{ $name }} <span class="text-xs text-slate-500">{{ $address }}</span></span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                @error('pages')<p class="text-sm text-danger">{{ $message }}</p>@enderror
                @error('pages.*')<p class="text-sm text-danger">{{ $message }}</p>@enderror
            </div>
        </fieldset>

        <x-admin::field name="is_active" label="Run this code on the website" type="checkbox" :value="$snippet->is_active" />

        <button class="btn btn-primary" type="submit">Save</button>
    </form>
</x-admin::layout>
