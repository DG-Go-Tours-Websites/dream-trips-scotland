<?php

namespace App\Http\Middleware;

use App\Support\Audit\ActivityRecorder;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Turns on History recording for a signed-in admin request. The change and its History entry are
 * saved in one database transaction: if either fails, neither is kept.
 */
class RecordAdminActivity
{
    /** These call outside services and change no versioned content, so they hold no transaction open. */
    private const NO_TRANSACTION = ['admin.enquiries.*', 'admin.sheets.test', 'admin.sheets.backfill', 'admin.ghl.test', 'admin.ghl.setup', 'admin.recaptcha.check', 'admin.security.threat.test', 'admin.cache.clear'];

    public function __construct(private ActivityRecorder $recorder) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethodSafe()) {
            return $next($request);
        }

        $this->recorder->start($request->user(), $request->route()?->getName(), $request->route()?->getActionMethod());

        if ($request->routeIs(self::NO_TRANSACTION)) {
            $response = $next($request);
            $response->getStatusCode() < 500 ? $this->recorder->flush() : $this->recorder->discard();

            return $response;
        }

        DB::beginTransaction();
        try {
            $response = $next($request);

            // Errors are already turned into responses here; a failed request keeps nothing.
            if (($response->exception ?? null) !== null || $response->getStatusCode() >= 500) {
                $this->recorder->discard();
                DB::rollBack();
            } else {
                $this->recorder->flush();
                DB::commit();
            }
        } catch (Throwable $e) {
            $this->recorder->discard();
            DB::rollBack();

            throw $e;
        }

        return $response;
    }
}
