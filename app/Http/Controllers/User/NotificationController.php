<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $inbox = Notification::inboxFor(auth()->id());
        $query = clone $inbox;

        if ($request->has('type') && $request->type) {
            if ($request->type === 'starred') {
                $query->where('is_starred', true);
            } elseif ($request->type === 'archived') {
                $query->where('is_archived', true);
            } else {
                $query->where('type', $request->type)->where('is_archived', false);
            }
        } else {
            $query->where('is_archived', false);
        }

        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $notifications = $query->latest()->paginate(20);

        $inboxCount = (clone $inbox)->where('is_archived', false)->unread()->count();
        $starredCount = (clone $inbox)->where('is_starred', true)->count();

        return view('user.notifications.index', compact('notifications', 'inboxCount', 'starredCount'));
    }

    public function markRead($id)
    {
        $this->notification($id)->setRecipientState(auth()->id(), ['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function toggleStar($id)
    {
        $isStarred = DB::transaction(function () use ($id) {
            $notification = Notification::forUser(auth()->id())->lockForUpdate()->findOrFail($id);
            $isStarred = !Notification::inboxFor(auth()->id())->findOrFail($id)->is_starred;
            $notification->setRecipientState(auth()->id(), ['is_starred' => $isStarred]);

            return $isStarred;
        }, 3);

        return response()->json(['success' => true, 'is_starred' => $isStarred]);
    }

    public function archive($id)
    {
        $this->notification($id)->setRecipientState(auth()->id(), ['is_archived' => true]);
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $notification = $this->notification($id);
        if ($notification->user_id === null) {
            $notification->setRecipientState(auth()->id(), ['is_deleted' => true]);
        } else {
            $notification->delete();
        }

        return response()->json(['success' => true]);
    }

    private function notification($id): Notification
    {
        return Notification::inboxFor(auth()->id())->findOrFail($id);
    }
}
