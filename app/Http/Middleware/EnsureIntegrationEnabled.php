<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureIntegrationEnabled
{
    public function handle(Request $request, Closure $next, $integration)
    {
        $keys = [
            'api' => ['integration_api_enabled', 'API integration is disabled.'],
            'sync' => ['integration_data_sync_enabled', 'Data synchronization is disabled.'],
            'slim' => ['integration_slim_enabled', 'SLIM API integration is disabled.'],
        ];

        if (isset($keys[$integration])) {
            [$settingKey, $message] = $keys[$integration];

            if (!integrationEnabled($settingKey)) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 503);
            }
        }

        return $next($request);
    }
}
