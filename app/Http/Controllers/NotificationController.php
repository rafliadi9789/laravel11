<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function getNotifications()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return response()->json([
            'unread' => $user->unreadNotifications,
            'read' => $user->readNotifications()->limit(5)->get(),
        ]);
    }

    public function markAsRead()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->unreadNotifications->markAsRead();

        return response()->json(['status' => 'success']);
    }
}
