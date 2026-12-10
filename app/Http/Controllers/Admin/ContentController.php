<?php

namespace App\Http\Controllers\Admin;

use App\Admin\ContentTypes;
use App\Admin\Ordering;
use App\Http\Controllers\Controller;
use App\Support\HtmlSanitizer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** List, add, edit, reorder and delete for every type in App\Admin\ContentTypes. */
class ContentController extends Controller
{
    public function index(Request $request, string $type): View
    {
        $config = $this->config($type);
        $query = $config['model']::query();
        $search = trim((string) $request->query('q'));

        if ($search !== '') {
            $query->where($config['title'], 'like', '%'.$search.'%');
        }
        if (isset($config['group'])) {
            $query->orderBy($config['group']);
        }
        if ($config['order']) {
            $query->orderBy('sort_order');
        }

        return view('admin.content.index', [
            'type' => $type,
            'config' => $config,
            'records' => $query->orderBy('id')->paginate(100)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(string $type): View
    {
        $config = $this->config($type);
        $record = new $config['model'];

        foreach (['is_active', 'is_published'] as $flag) {
            if (collect($config['fields'])->contains('name', $flag)) {
                $record->{$flag} = true;
            }
        }

        return view('admin.content.form', compact('type', 'config', 'record'));
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $config = $this->config($type);
        $record = new $config['model'];
        $this->save($request, $config, $record);

        return redirect()->route('admin.content.index', $type)->with('status', ucfirst($config['singular']).' added.');
    }

    public function edit(string $type, int $id): View
    {
        $config = $this->config($type);
        $record = $config['model']::findOrFail($id);

        return view('admin.content.form', compact('type', 'config', 'record'));
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $config = $this->config($type);
        $this->save($request, $config, $config['model']::findOrFail($id));

        return redirect()->route('admin.content.edit', [$type, $id])->with('status', 'Saved.');
    }

    public function move(Request $request, string $type, int $id): RedirectResponse
    {
        $config = $this->config($type);
        abort_unless($config['order'], 404);
        $record = $config['model']::findOrFail($id);
        $siblings = $config['model']::query();

        if ($group = $config['group'] ?? null) {
            $siblings->where($group, $record->{$group});
        }

        Ordering::move($siblings, $record, $request->input('direction') === 'up' ? 'up' : 'down');

        return back();
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $config = $this->config($type);
        $config['model']::findOrFail($id)->delete();

        return redirect()->route('admin.content.index', $type)->with('status', ucfirst($config['singular']).' moved to Trash.');
    }

    public function config(string $type): array
    {
        return ContentTypes::all()[$type] ?? abort(404);
    }

    public function save(Request $request, array $config, Model $record): void
    {
        $rules = [];
        $fields = collect($config['fields'])->reject(fn ($field) => ($field['locked'] ?? false) && $record->exists);

        // A blank address is made from the title.
        foreach ($fields->where('type', 'slug') as $field) {
            $request->merge([$field['name'] => Str::slug($request->input($field['name']) ?: $request->input($field['from']))]);
        }

        foreach ($fields as $field) {
            $rules[$field['name']] = match ($field['type']) {
                'checkbox' => ['boolean'],
                'select' => ['required', Rule::in(array_keys($field['options']))],
                'slug' => array_values(array_filter([
                    'required', 'string', 'max:150',
                    Rule::unique($record->getTable(), $field['name'])->ignore($record->getKey()),
                    // Articles and tour types share the address space with pages.
                    isset($field['not_in']) ? Rule::unique((new $field['not_in'])->getTable(), 'slug') : null,
                    Rule::notIn(['admin', 'packages', 'package', 'enquiry', 'up', 'storage', 'build', 'images']),
                ])),
                default => $field['rules'],
            };
        }

        $attributes = array_map(fn ($field) => Str::lower($field['label']), $fields->keyBy('name')->all());
        $data = $request->validate($rules, ['unique' => 'That :attribute is already used, possibly by an item in the Trash.'], $attributes);

        foreach ($fields as $field) {
            $name = $field['name'];
            if ($field['type'] === 'richtext') {
                $data[$name] = HtmlSanitizer::clean($data[$name] ?? null);
            }
            if ($name === 'sort_order' && ($data[$name] ?? null) === null) {
                $data[$name] = $record->exists ? 0 : $config['model']::max('sort_order') + 1;
            }
        }

        $record->forceFill($data)->save();
    }
}
