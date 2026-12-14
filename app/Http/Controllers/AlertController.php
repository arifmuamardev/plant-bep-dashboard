<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        $query = Alert::with('rule');
        
        $filter = $request->input('filter');
        if ($filter === 'unread') {
            $query = $query->unread();
        }

        $alerts = $query->latest()->paginate(15)->withQueryString();
        $unreadCount = Alert::unread()->count();

        return view('alerts.index', compact('alerts', 'unreadCount', 'filter'));
    }

    public function markAsRead(Alert $alert)
    {
        $alert->update(['is_read' => true]);

        return back()->with('success', 'Peringatan ditandai sebagai dibaca.');
    }

    public function markAllAsRead()
    {
        Alert::unread()->update(['is_read' => true]);

        return back()->with('success', 'Semua peringatan ditandai sebagai dibaca.');
    }

    public function destroy(Alert $alert)
    {
        $alert->delete();

        return back()->with('success', 'Catatan peringatan berhasil dihapus.');
    }
}
