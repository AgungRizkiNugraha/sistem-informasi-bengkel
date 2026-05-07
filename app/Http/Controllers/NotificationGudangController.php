<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationGudangController extends Controller
{
    public function getNotifications()
    {
        $userRole = auth()->user()->role; // Ambil role user yang login

    $notifications = Notification::where('is_read', false)
        ->where(function ($query) use ($userRole) {
            $query->where('role', $userRole) // Notifikasi sesuai role user
                ->orWhereNull('role'); // Atau notifikasi umum (role NULL)
        })
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    return response()->json($notifications);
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

}
