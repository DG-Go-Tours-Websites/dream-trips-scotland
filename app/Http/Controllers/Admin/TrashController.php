<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Audit\ActivityRecorder;
use App\Support\Security\Passkeys;
use App\Support\Versioning\Restorer;
use App\Support\Versioning\Snapshot;
use App\Support\Versioning\Trash;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

/** Deleted content: restore it, or delete it for good after proving who you are again. */
class TrashController extends Controller
{
    public function index(): View
    {
        return view('admin.trash.index', ['items' => Trash::items()]);
    }

    public function restore(string $type, int $id, ActivityRecorder $recorder, Restorer $restorer): RedirectResponse
    {
        $model = $this->item($type, $id);
        if ($note = Trash::note($model)) {
            return back()->with('error', $note);
        }

        $recorder->as('restored');
        $model->restore();

        $response = back()->with('status', '“'.Trash::label($model).'” was restored.');
        $warnings = $restorer->missing($model);

        return $warnings ? $response->with('error', implode(' ', $warnings)) : $response;
    }

    /** Options for the browser, to confirm with a passkey instead of the password. */
    public function passkeyOptions(Request $request, Passkeys $passkeys): JsonResponse
    {
        return response()->json(json_decode($passkeys->loginOptions($request)));
    }

    public function destroy(Request $request, string $type, int $id, Passkeys $passkeys, ActivityRecorder $recorder): RedirectResponse
    {
        $model = $this->item($type, $id);
        $data = $request->validate(['password' => ['nullable', 'string'], 'credential' => ['nullable', 'string', 'max:20000']]);
        $user = $request->user();
        $key = "purge|{$user->id}|{$request->ip()}";

        // No exception here: that would undo the count of failed tries along with the request.
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->with('error', 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.');
        }

        $proved = filled($data['credential'] ?? null)
            ? (bool) $passkeys->login($request, $data['credential'])?->is($user)
            : filled($data['password'] ?? null) && Hash::check($data['password'], $user->password);

        if (! $proved) {
            RateLimiter::hit($key);

            return back()->with('error', 'Nothing was deleted: enter your own password (or use your passkey) to delete for good.');
        }

        RateLimiter::clear($key);
        $label = Trash::label($model);
        $recorder->as('purged');
        Trash::purge($model);

        return back()->with('status', "“{$label}” was deleted permanently.");
    }

    private function item(string $type, int $id): Model
    {
        $class = Snapshot::TRASHABLE[$type][0] ?? abort(404);

        return $class::onlyTrashed()->findOrFail($id);
    }
}
