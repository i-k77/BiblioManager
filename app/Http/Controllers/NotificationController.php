<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Afficher les notifications
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $notifications = $user->notifications()
            ->with('loan.book')
            ->latest()
            ->get();

        $unreadCount = $user->notifications()
            ->where('is_read', false)
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    // Marquer une notification comme lue
    public function markAsRead(int $id)
    {
        /** @var User $user */
        $user = Auth::user();

        $notification = $user->notifications()
            ->findOrFail($id);

        $notification->update([
            'is_read' => true,
        ]);

        return back()->with(
            'success',
            'Notification marquée comme lue.'
        );
    }

    // Marquer toutes les notifications comme lues
    public function markAllAsRead()
    {
        /** @var User $user */
        $user = Auth::user();

        $user->notifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
            ]);

        return back()->with(
            'success',
            'Toutes les notifications ont été lues.'
        );
    }
}
