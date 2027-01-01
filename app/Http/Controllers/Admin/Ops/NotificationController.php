<?php

namespace App\Http\Controllers\Admin\Ops;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $notifications = DB::table('notifications as n')
            ->leftJoin('notification_reads as r', function ($join) use ($userId) {
                $join->on('r.notification_id', '=', 'n.id')
                    ->where('r.user_id', '=', $userId);
            })
            ->where(fn ($q) => $q->where('n.user_id', $userId)->orWhereNull('n.user_id'))
            ->select('n.*', 'r.read_at')
            ->orderByDesc('n.created_at')
            ->paginate(20);

        return view('admin.ops.notifications.index', compact('notifications'));
    }

    public function markRead(Request $request, string $id): RedirectResponse
    {
        DB::table('notification_reads')->updateOrInsert(
            ['notification_id' => $id, 'user_id' => $request->user()->id],
            ['id' => DB::table('notification_reads')->where('notification_id', $id)->where('user_id', $request->user()->id)->value('id') ?? (string) Str::uuid(), 'read_at' => now()]
        );

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $userId = $request->user()->id;
        $ids = DB::table('notifications')
            ->where(fn ($q) => $q->where('user_id', $userId)->orWhereNull('user_id'))
            ->pluck('id');

        foreach ($ids as $id) {
            DB::table('notification_reads')->updateOrInsert(
                ['notification_id' => $id, 'user_id' => $userId],
                ['id' => DB::table('notification_reads')->where('notification_id', $id)->where('user_id', $userId)->value('id') ?? (string) Str::uuid(), 'read_at' => now()]
            );
        }

        return back()->with('success', 'Seluruh notifikasi ditandai sudah dibaca.');
    }
}
