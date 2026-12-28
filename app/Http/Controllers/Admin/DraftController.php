<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminDraft;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Drafts of unsaved form changes (see resources/js/admin/drafts.js). The page sends its form's values when the
 * inactivity warning opens; after the next sign-in RestoreDraft puts them back into the same page's form.
 * These routes do not count as activity (EnforceIdleTimeout), or saving a draft would stop the sign-out.
 */
class DraftController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $path = $request->input('path');
        abort_unless(AdminDraft::validPath($path), 422);

        $fields = AdminDraft::clean($request->except(['_token', '_method', 'path']));
        $userId = (int) $request->user()->getAuthIdentifier();

        AdminDraft::purgeOld();
        AdminDraft::updateOrCreate(
            ['admin_user_id' => $userId, 'path_hash' => AdminDraft::hashOf($path)],
            ['path' => $path, 'fields' => $fields],
        )->touch();

        return response()->json(['saved' => true]);
    }

    /** Drop a draft: the person stayed signed in, saved the form, or chose to discard the restored changes. */
    public function destroy(Request $request): JsonResponse|RedirectResponse
    {
        $path = $request->input('path');
        abort_unless(AdminDraft::validPath($path), 422);

        AdminDraft::forPath((int) $request->user()->getAuthIdentifier(), $path)?->delete();

        return $request->expectsJson() || $request->boolean('beacon')
            ? response()->json(['discarded' => true])
            : redirect($path)->with('status', 'The restored changes were discarded. This is the saved version of the page.');
    }
}
