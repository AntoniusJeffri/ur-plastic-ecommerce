<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::latest()->paginate(20);
        $users = User::where('role', 'user')->get();
        return view('admin.notifications.index', compact('notifications', 'users'));
    }

    public function broadcast(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:orders,shipping,promotions,system',
        ]);

        if ($request->target === 'all') {
            Notification::create([
                'user_id' => null,
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
            ]);
        } else {
            foreach ($request->user_ids ?? [] as $userId) {
                Notification::create([
                    'user_id' => $userId,
                    'title' => $request->title,
                    'message' => $request->message,
                    'type' => $request->type,
                ]);
            }
        }

        return back()->with('success', 'Notifikasi berhasil dikirim.');
    }
}
