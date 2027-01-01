<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $systemInfo = [
            'app_name' => config('app.name'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
            'db_driver' => config('database.default'),
            'rls_context_enabled' => config('supabase.rls.enabled') ? 'Aktif' : 'Nonaktif',
        ];

        return view('admin.settings.index', compact('user', 'systemInfo'));
    }
}
