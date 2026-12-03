<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * For hosting without cron: after a response is sent, run the hourly
 * housekeeping at most once an hour, triggered by normal site visits.
 */
class RunMaintenanceOnTraffic
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! config('everwell.web_cron') || app()->runningUnitTests()) {
            return;
        }

        try {
            if (Cache::add('everwell:web-cron', now()->timestamp, 3600)) {
                Artisan::call('everwell:expire-unpaid');
            }
        } catch (Throwable $e) {
            Log::warning('Web cron failed', ['error' => $e->getMessage()]);
        }
    }
}
