<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** The History tab: every change made in the admin, newest first. Read-only. */
class HistoryController extends Controller
{
    public function __invoke(Request $request): View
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
        ]);
    }
}
