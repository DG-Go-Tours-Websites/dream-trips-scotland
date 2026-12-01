<?php

namespace App\Http\Controllers\Admin;

use App\Admin\SectionData;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\HtmlSanitizer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    /** Pages whose content is the rich text body rather than sections. */
    private const TEXT_PAGES = ['terms-and-conditions', 'privacy-policy'];

    public function index(): View
    {
        return view('admin.pages.index', ['pages' => Page::withCount('sections')->orderBy('title')->get()]);
    }

    public function edit(Page $page): View
    {
        $page->load('sections');

        return view('admin.pages.edit', [
            'page' => $page,
            'isText' => $this->isText($page),
            'isPublic' => ! in_array($page->slug, ['shared', 'package-template'], true),
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $request->validate([
            // Sent as the last field: if it is missing, the server cut the form short.
            'form_complete' => ['accepted'],
            'title' => ['required', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'social_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'noindex' => ['boolean'],
            'body' => ['nullable', 'string', 'max:200000'],
            'sections' => ['nullable', 'array'],
            'sections.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ], ['form_complete.accepted' => 'The form was too large to be received in full, so nothing was saved.']);

        DB::transaction(function () use ($request, $page, $data) {
            $values = collect($data)->only(['title', 'seo_title', 'meta_description', 'social_media_id', 'noindex'])->all();
            if ($this->isText($page)) {
                $values['body'] = HtmlSanitizer::clean($data['body'] ?? null);
            }
            $page->update($values);

            foreach ($page->sections as $section) {
                if (! $request->has("sections.{$section->id}")) {
                    continue;
                }
                $section->update([
                    'data' => SectionData::apply($section->data, $request->input("sections.{$section->id}.data", [])),
                    'is_active' => $request->boolean("sections.{$section->id}.is_active"),
                    'sort_order' => (int) $request->input("sections.{$section->id}.sort_order", $section->sort_order),
                ]);
            }
        });

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Saved.');
    }

    private function isText(Page $page): bool
    {
        return in_array($page->slug, self::TEXT_PAGES, true) || filled($page->body);
    }
}
