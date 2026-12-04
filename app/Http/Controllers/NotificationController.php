<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $query = Notification::latest();

        if ($filter === 'stok_minimum') $query->where('type', 'stok_minimum');
        elseif ($filter === 'transaksi') $query->where('type', 'transaksi');
        elseif ($filter === 'unread') $query->where('is_read', false);

        $notifications = $query->paginate(15)->withQueryString();
        return view('notifications.index', compact('notifications', 'filter'));
    }

    public function markRead(Notification $notification)
    {
        $notification->update(['is_read' => true]);
        return back();
    }

    public function markAllRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}