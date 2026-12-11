<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    public function lire(Notification $notification)
    {
        abort_unless((int) $notification->user_id === (int) auth()->id(), 403);

        $notification->lu = true;
        $notification->save();

        return $notification->lien
            ? redirect($notification->lien)
            : redirect()->route('notifications.index');
    }

    public function toutLire()
    {
        Notification::where('user_id', auth()->id())->where('lu', false)->update(['lu' => true]);

        return redirect()->route('notifications.index');
    }
}