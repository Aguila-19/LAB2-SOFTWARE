<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class NotificationController extends Controller
{
    /**
     * Display a listing of user notifications.
     */
    public function index()
    {
        $user = Auth::user();
        
        $notifications = Notification::where('user_id', $user->id)
            ->with('reservation.cubicle')
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Notifications/Index', [
            'notifications' => $notifications,
        ]);
    }

    /**
     * Mark a notification as read.
     */
    public function read(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->update(['read_at' => now()]);

        return redirect()->back()->with('success', 'Notificación marcada como leída.');
    }

    /**
     * Respond to an attendance check notification.
     */
    public function respond(Request $request, Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'response' => 'required|in:yes,no',
        ]);

        $reservation = $notification->reservation;
        if (!$reservation) {
            return redirect()->back()->with('error', 'Reserva no encontrada.');
        }

        if ($request->response === 'yes') {
            $reservation->update([
                'attendance_confirmed' => true,
            ]);
            
            $notification->update(['read_at' => now()]);

            return redirect()->back()->with('success', 'Asistencia confirmada.');
        } else {
            $reservation->update([
                'status' => 'cancelada',
                'attendance_confirmed' => false,
            ]);

            $cubicle = $reservation->cubicle;
            if ($cubicle && $cubicle->status === 'ocupado') {
                $cubicle->update(['status' => 'disponible']);
            }

            $notification->update(['read_at' => now()]);

            return redirect()->back()->with('success', 'Reserva cancelada y cubículo liberado.');
        }
    }
}
