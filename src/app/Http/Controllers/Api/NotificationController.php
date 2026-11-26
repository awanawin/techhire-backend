<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Daftar notifikasi milik user yang login.
    public function index(Request $request)
    {
        $query = Notification::query()
            ->where('user_id', $request->user()->id)
            ->latest();

        if ($request->boolean('unread_only')) {
            $query->whereNull('read_at');
        }

        $notifications = $query->paginate(
            min(max($request->integer('per_page', 10), 1), 100)
        );

        return response()->json([
            'success' => true,
            'message' => 'Daftar notifikasi berhasil diambil.',
            'data' => $notifications,
            'unread_count' => Notification::query()
                ->where('user_id', $request->user()->id)
                ->whereNull('read_at')
                ->count(),
        ]);
    }

    // Detail notifikasi.
    public function show(Request $request, int $id)
    {
        $notification = Notification::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail notifikasi berhasil diambil.',
            'data' => $notification,
        ]);
    }

    // Tandai satu notifikasi sudah dibaca.
    public function markAsRead(Request $request, int $id)
    {
        $notification = Notification::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        if (!$notification->read_at) {
            $notification->update([
                'read_at' => now('Asia/Jakarta'),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil ditandai sudah dibaca.',
            'data' => $notification->fresh(),
        ]);
    }

    // Tandai seluruh notifikasi sudah dibaca.
    public function markAllAsRead(Request $request)
    {
        $updated = Notification::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update([
                'read_at' => now('Asia/Jakarta'),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Seluruh notifikasi berhasil ditandai sudah dibaca.',
            'updated_count' => $updated,
        ]);
    }
}
