<?php

namespace App\Http\Controllers\Admin\Ops;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OperationalReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $report = [
            'sacraments_total' => DB::table('sacrament_applications')->count(),
            'sacraments_completed' => DB::table('sacrament_applications')->where('status', 'completed')->count(),
            'activities_total' => DB::table('activities')->count(),
            'activity_registrations' => DB::table('activity_registrations')->count(),
            'organizations_total' => DB::table('organizations')->count(),
            'organization_members' => DB::table('organization_members')->where('status', 'active')->count(),
            'news_published' => DB::table('news')->where('status', 'published')->count(),
            'news_draft' => DB::table('news')->where('status', 'draft')->count(),
            'warta_published' => DB::table('warta_editions')->where('status', 'published')->count(),
            'finance_income' => $user->hasPermission('finance.view')
                ? (float) DB::table('financial_transactions')->where('status', 'posted')->where('flow_type', 'income')->sum('amount')
                : null,
            'finance_expense' => $user->hasPermission('finance.view')
                ? (float) DB::table('financial_transactions')->where('status', 'posted')->where('flow_type', 'expense')->sum('amount')
                : null,
        ];

        return view('admin.ops.reports.index', compact('report'));
    }
}
