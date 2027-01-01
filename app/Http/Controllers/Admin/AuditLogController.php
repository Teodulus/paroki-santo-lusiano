<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $action = trim((string) $request->query('action', ''));
        $result = (string) $request->query('result', '');

        $logs = AuditLog::when($action !== '', fn ($q) => $q->where('action', 'like', "%{$action}%"))
            ->when($result !== '', fn ($q) => $q->where('result', $result))
            ->latest('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.audit.index', compact('logs', 'action', 'result'));
    }
}
