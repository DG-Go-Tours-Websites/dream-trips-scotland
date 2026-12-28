<?php

namespace App\Http\Controllers\Admin;

use App\Admin\SnippetTargets;
use App\Http\Controllers\Controller;
use App\Models\CodeSnippet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * The Header & Footer tab. Admins only (routes/admin.php): the code runs in every visitor's browser,
 * so it is stored and printed exactly as typed and is never passed through HtmlSanitizer.
 */
class CodeSnippetController extends Controller
{
    public function index(): View
    {
        return view('admin.snippets.index', ['snippets' => CodeSnippet::orderBy('id')->get()]);
    }

    public function create(): View
    {
        return $this->form(new CodeSnippet(['type' => 'script', 'placement' => 'head', 'scope' => 'all', 'is_active' => true]));
    }

    public function store(Request $request): RedirectResponse
    {
        $snippet = CodeSnippet::create($this->validated($request));

        return redirect()->route('admin.snippets.index')->with('status', "“{$snippet->name}” added.");
    }

    public function edit(CodeSnippet $snippet): View
    {
        return $this->form($snippet);
    }

    public function update(Request $request, CodeSnippet $snippet): RedirectResponse
    {
        $snippet->update($this->validated($request));

        return redirect()->route('admin.snippets.index')->with('status', "“{$snippet->name}” saved.");
    }

    public function toggle(CodeSnippet $snippet): RedirectResponse
    {
        $snippet->update(['is_active' => ! $snippet->is_active]);

        return back()->with('status', "“{$snippet->name}” ".($snippet->is_active ? 'is running again.' : 'paused. It no longer runs on the website.'));
    }

    public function destroy(CodeSnippet $snippet): RedirectResponse
    {
        $snippet->delete();

        return redirect()->route('admin.snippets.index')->with('status', "“{$snippet->name}” deleted.");
    }

    private function form(CodeSnippet $snippet): View
    {
        return view('admin.snippets.form', ['snippet' => $snippet, 'groups' => SnippetTargets::groups()]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(array_keys(CodeSnippet::TYPES))],
            'placement' => ['required', Rule::in(array_keys(CodeSnippet::PLACEMENTS))],
            'code' => ['required', 'string', 'max:100000'],
            'scope' => ['required', Rule::in(['all', 'pages'])],
            'pages' => ['nullable', 'array', 'max:500'],
            'pages.*' => ['string', Rule::in(SnippetTargets::addresses())],
            'is_active' => ['boolean'],
        ], [
            'pages.*.in' => 'One of the chosen pages no longer exists. Please choose again.',
        ], ['name' => 'name', 'code' => 'code']);

        if ($data['scope'] === 'pages' && empty($data['pages'])) {
            throw ValidationException::withMessages(['pages' => 'Choose at least one page, or choose “Entire website”.']);
        }

        // Pages are kept only for "specific pages"; switching back to the whole site forgets them.
        $data['pages'] = $data['scope'] === 'pages' ? array_values(array_unique($data['pages'])) : null;
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        return $data;
    }
}
