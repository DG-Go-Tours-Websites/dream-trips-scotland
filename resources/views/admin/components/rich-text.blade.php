{{-- Formatting editor. Without JavaScript the HTML can still be edited in the textarea. --}}
@props(['id', 'name', 'value' => ''])
<div x-data="richText" class="rounded-md border border-slate-300 bg-white">
    <div class="flex flex-wrap gap-1 border-b border-slate-200 p-1.5" x-show="ready" x-cloak role="toolbar" aria-label="Formatting">
        <button type="button" class="btn btn-small" :disabled="html" @click="command('formatBlock', 'p')">Paragraph</button>
        <button type="button" class="btn btn-small" :disabled="html" @click="command('formatBlock', 'h2')">Heading</button>
        <button type="button" class="btn btn-small" :disabled="html" @click="command('formatBlock', 'h3')">Subheading</button>
        <button type="button" class="btn btn-small font-bold" :disabled="html" @click="command('bold')">Bold</button>
        <button type="button" class="btn btn-small italic" :disabled="html" @click="command('italic')">Italic</button>
        <button type="button" class="btn btn-small" :disabled="html" @click="command('insertUnorderedList')">Bullets</button>
        <button type="button" class="btn btn-small" :disabled="html" @click="command('insertOrderedList')">Numbers</button>
        <button type="button" class="btn btn-small" :disabled="html" @click="link()">Link</button>
        <button type="button" class="btn btn-small" :disabled="html" @click="command('unlink')">Unlink</button>
        <button type="button" class="btn btn-small ml-auto" @click="toggle()" x-text="html ? 'Editor' : 'HTML'"></button>
    </div>
    <div x-ref="editor" class="editor p-3" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="{{ $id }}-label"
         x-show="ready && !html" x-cloak @input="sync()" @paste.prevent="paste($event)">{!! \App\Support\HtmlSanitizer::clean((string) $value) !!}</div>
    <textarea x-ref="source" id="{{ $id }}" name="{{ $name }}" rows="12" class="w-full p-3 font-mono text-sm" x-show="!ready || html">{{ $value }}</textarea>
    <span id="{{ $id }}-label" class="sr-only">Formatted text</span>
</div>
