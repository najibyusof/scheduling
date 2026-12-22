<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Setting;
use Illuminate\Http\Request;
use Auth;

class ConfigurationController extends Controller
{
    private $integrations = [
        'integration_api_enabled' => [
            'name' => 'REST API (Laravel Passport)',
            'description' => 'Allow external systems to log in and read or send master data through the /api endpoints.',
        ],
        'integration_data_sync_enabled' => [
            'name' => 'Staging data synchronization',
            'description' => 'Allow the Synchronize Data action for users, programs and courses to copy rows from the staging tables.',
        ],
        'integration_slim_enabled' => [
            'name' => 'SLIM API calendar sync',
            'description' => 'Allow sending academic calendar data to the external SLIM API.',
        ],
    ];

    public function index()
    {
        $this->ensureAdmin();

        $integrations = $this->integrations;
        $values = [];
        foreach ($integrations as $key => $integration) {
            $values[$key] = integrationEnabled($key);
        }

        return view('configuration.index', compact('integrations', 'values'));
    }

    public function update(Request $request)
    {
        $this->ensureAdmin();

        foreach ($this->integrations as $key => $integration) {
            $value = $request->input($key, '0') === '1' ? '1' : '0';
            Setting::setValue($key, $value);
        }

        session(['successStatus' => 'Successfully update integration configuration']);
        return redirect()->route('configuration.view');
    }

    private function ensureAdmin()
    {
        $user = Auth::user();

        if (!$user || (int) optional($user->rolesession)->id !== 1) {
            abort(403, "You don't have permissions to access this page.");
        }
    }
}
