<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function getNotifications()
{
    $userRole = auth()->user()->role;

    // Hitung semua notifikasi belum dibaca untuk badge
    $total = Notification::where('is_read', false)
        ->where(function ($query) use ($userRole) {
            $query->where('role', $userRole)
                  ->orWhereNull('role');
        })
        ->count();

    // Ambil 5 notifikasi terbaru
    $notifications = Notification::where('is_read', false)
        ->where(function ($query) use ($userRole) {
            $query->where('role', $userRole)
                  ->orWhereNull('role');
        })
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    return response()->json([
        'notifications' => $notifications,
        'total' => $total
    ]);
}


    public function markAsRead($id)
    {
        $notifications = Notification::find($id);
        if ($notifications) {
            $notifications->update([
                'is_read' => true,
            ]);
        }
        return response()->json(['success' => true]);
    }

    public function showAll()
{
    $userRole = auth()->user()->role;

    $notifications = Notification::where('is_read', false) // hanya yang belum dibaca
        ->where(function ($query) use ($userRole) {
            $query->where('role', $userRole)
                  ->orWhereNull('role');
        })
        ->orderBy('created_at', 'desc')
        ->get();

    return view('Staf_administrasi.notificationdetail', compact('notifications'));
}

}
