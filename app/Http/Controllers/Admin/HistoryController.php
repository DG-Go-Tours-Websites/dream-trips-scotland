<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Support\Audit\ActivityRecorder;
use App\Support\Versioning\Restorer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** The History tab: every change made in the admin, newest first. Entries are read-only; versions can be restored. */
class HistoryController extends Controller
{
    public function index(Request $request, Restorer $restorer): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'user' => ['nullable', 'string', 'max:255'],
            'action' => ['nullable', 'in:'.implode(',', array_keys(ActivityLog::ACTIONS))],
            'type' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        return view('admin.history.index', [
            'filters' => $filters,
            'entries' => ActivityLog::filter($filters)->latest()->latest('id')->paginate(30)->withQueryString(),
            'users' => ActivityLog::distinct()->orderBy('user_name')->pluck('user_name'),
            'types' => ActivityLog::distinct()->orderBy('subject_type')->pluck('subject_type'),
            'restorer' => $restorer,
        ]);
    }

    /** Step 1: the item now beside the chosen version, with a tick box per field. */
    public function compare(Request $request, ActivityLog $entry, Restorer $restorer): View
    {
        $versions = $restorer->versions($entry);
        $version = in_array($request->query('version'), $versions, true) ? $request->query('version') : ($versions[0] ?? 'before');

        return view('admin.history.restore', [
            'entry' => $entry,
            'versions' => $versions,
            'version' => $version,
            'plan' => $restorer->plan($entry, $version),
        ]);
    }

    /** Step 2, after confirming. The save is recorded as "Restored", so it can be undone the same way. */
    public function restore(Request $request, ActivityLog $entry, Restorer $restorer, ActivityRecorder $recorder): RedirectResponse
    {
        $data = $request->validate([
            'version' => ['required', 'in:before,after'],
            'fields' => ['nullable', 'array'],
            'fields.*' => ['string', 'max:100'],
            'new_slug' => ['nullable', 'string', 'max:150'],
            'confirm' => ['accepted'],
        ], ['confirm.accepted' => 'Tick the box to confirm the restore.']);

        $recorder->as('restored');
        $warnings = $restorer->restore($entry, $data['version'], $data['fields'] ?? [], $data['new_slug'] ?? null, $request);

        $response = redirect()->route('admin.history')->with('status', "“{$entry->subject_label}” was restored.");

        return $warnings ? $response->with('error', implode(' ', $warnings)) : $response;
    }
}
