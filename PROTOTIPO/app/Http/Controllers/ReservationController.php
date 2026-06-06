<?php

namespace App\Http\Controllers;

use App\Models\Cubicle;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ReservationController extends Controller
{
    /**
     * Display the dashboard summaries and statistics.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // General stats
        $totalCubicles = Cubicle::count();
        $availableCubiclesCount = Cubicle::where('status', 'disponible')->count();
        $occupiedCubiclesCount = Cubicle::where('status', 'ocupado')->count();
        $maintenanceCubiclesCount = Cubicle::where('status', 'mantenimiento')->count();

        $activeReservationsQuery = Reservation::where('status', 'activa');
        $allReservationsCount = Reservation::count();

        if ($user->role === 'student') {
            // Student-specific stats
            $activeReservationsCount = (clone $activeReservationsQuery)->where('user_id', $user->id)->count();
            
            // Next reservation
            $nextReservation = Reservation::with('cubicle')
                ->where('user_id', $user->id)
                ->where('status', 'activa')
                ->where('reservation_date', '>=', Carbon::today()->toDateString())
                ->orderBy('reservation_date')
                ->orderBy('start_time')
                ->first();
                
            $myReservationsCount = Reservation::where('user_id', $user->id)->count();
        } else {
            // Admin stats
            $activeReservationsCount = (clone $activeReservationsQuery)->count();
            
            // Next reservation overall
            $nextReservation = Reservation::with(['cubicle', 'user'])
                ->where('status', 'activa')
                ->where('reservation_date', '>=', Carbon::today()->toDateString())
                ->orderBy('reservation_date')
                ->orderBy('start_time')
                ->first();
                
            $myReservationsCount = 0;
        }

        // Available cubicles lists (for quick view)
        $availableCubiclesList = Cubicle::where('status', 'disponible')->take(5)->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_cubicles' => $totalCubicles,
                'available_cubicles' => $availableCubiclesCount,
                'occupied_cubicles' => $occupiedCubiclesCount,
                'maintenance_cubicles' => $maintenanceCubiclesCount,
                'active_reservations' => $activeReservationsCount,
                'all_reservations' => $allReservationsCount,
                'my_reservations' => $myReservationsCount,
            ],
            'next_reservation' => $nextReservation,
            'available_cubicles_list' => $availableCubiclesList,
        ]);
    }

    /**
     * Display a list of reservations.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Admins see all reservations
            $reservations = Reservation::with(['user', 'cubicle'])
                ->orderBy('reservation_date', 'desc')
                ->orderBy('start_time', 'desc')
                ->get();
        } else {
            // Students only see their own
            $reservations = Reservation::with('cubicle')
                ->where('user_id', $user->id)
                ->orderBy('reservation_date', 'desc')
                ->orderBy('start_time', 'desc')
                ->get();
        }

        // Also fetch all available cubicles for the reservation creation form
        $cubicles = Cubicle::where('status', 'disponible')->get();

        return Inertia::render('Reservations/Index', [
            'reservations' => $reservations,
            'cubicles' => $cubicles,
        ]);
    }

    /**
     * Store a newly created reservation in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // 1. Only students can create reservations
        if ($user->role !== 'student') {
            return redirect()->back()->with('error', 'Solo los estudiantes pueden realizar reservas de cubículos.');
        }

        // 2. Validate all inputs
        $request->validate([
            'cubicle_id' => 'required|exists:cubicles,id',
            'full_name' => 'required|string|max:255',
            'career' => 'required|string|max:255',
            'student_code' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'reason' => 'required|string|max:1000',
            'reservation_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'students_quantity' => 'required|integer|min:3|max:10',
        ], [
            'cubicle_id.required' => 'Debe seleccionar un cubículo.',
            'cubicle_id.exists' => 'El cubículo seleccionado no existe.',
            'full_name.required' => 'El nombre completo es obligatorio.',
            'career.required' => 'La carrera es obligatoria.',
            'student_code.required' => 'El código de estudiante es obligatorio.',
            'phone.required' => 'El teléfono es obligatorio.',
            'reason.required' => 'El motivo de uso es obligatorio.',
            'reservation_date.required' => 'La fecha de la reserva es obligatoria.',
            'reservation_date.date' => 'La fecha de la reserva debe ser una fecha válida.',
            'start_time.required' => 'La hora de inicio es obligatoria.',
            'end_time.required' => 'La hora de finalización es obligatoria.',
            'students_quantity.required' => 'La cantidad de estudiantes es obligatoria.',
            'students_quantity.integer' => 'La cantidad de estudiantes debe ser un número entero.',
            'students_quantity.min' => 'La cantidad de estudiantes debe ser de al menos 3.',
            'students_quantity.max' => 'La cantidad de estudiantes no puede superar los 10.',
        ]);

        $cubicleId = $request->cubicle_id;
        $date = $request->reservation_date;
        $startTime = $request->start_time;
        $endTime = $request->end_time;
        $studentsQuantity = (int)$request->students_quantity;

        // 3. Validation: Date must be today or in the future
        $today = Carbon::today()->toDateString();
        if ($date < $today) {
            return redirect()->back()->withErrors([
                'reservation_date' => 'La fecha de la reserva no puede ser anterior a la fecha de hoy.'
            ])->withInput();
        }

        // 4. Validation: End time must be greater than start time
        if ($endTime <= $startTime) {
            return redirect()->back()->withErrors([
                'end_time' => 'La hora de finalización debe ser mayor que la hora de inicio.'
            ])->withInput();
        }

        // 5. Validation: Cubicle must exist and be available in DB
        $cubicle = Cubicle::find($cubicleId);
        if (!$cubicle) {
            return redirect()->back()->with('error', 'El cubículo seleccionado no existe.');
        }

        if ($cubicle->status !== 'disponible') {
            return redirect()->back()->with('error', 'El cubículo seleccionado no está disponible (estado actual: ' . $cubicle->status . ').');
        }

        // Validate that students_quantity matches the cubicle bounds
        if ($studentsQuantity < $cubicle->min_capacity || $studentsQuantity > $cubicle->max_capacity) {
            return redirect()->back()->withErrors([
                'students_quantity' => "La cantidad de estudiantes para este cubículo debe estar entre {$cubicle->min_capacity} y {$cubicle->max_capacity}."
            ])->withInput();
        }

        // 6. Validation: No duplicate or overlapping reservations for the same cubicle on the same day/time
        // Overlap logic: (StartA < EndB) AND (EndA > StartB)
        $overlap = Reservation::where('cubicle_id', $cubicleId)
            ->where('reservation_date', $date)
            ->where('status', 'activa')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where('start_time', '<', $endTime)
                      ->where('end_time', '>', $startTime);
            })
            ->first();

        if ($overlap) {
            return redirect()->back()->withErrors([
                'start_time' => 'El horario seleccionado ya está reservado para este cubículo.'
            ])->with('error', 'El cubículo ya está reservado en ese horario por otro usuario.');
        }

        // Create the reservation
        $reservation = Reservation::create([
            'user_id' => $user->id,
            'cubicle_id' => $cubicleId,
            'full_name' => $request->full_name,
            'career' => $request->career,
            'student_code' => $request->student_code,
            'phone' => $request->phone,
            'reason' => $request->reason,
            'reservation_date' => $date,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'students_quantity' => $studentsQuantity,
            'status' => 'activa',
        ]);

        // A) Create Immediate Notification
        \App\Models\Notification::create([
            'user_id' => $user->id,
            'reservation_id' => $reservation->id,
            'title' => 'Reservado con éxito',
            'message' => 'Tu cubículo fue reservado con éxito. Revisa los detalles en la sección Mis reservas.',
            'type' => 'info',
        ]);

        // B) Create 10 minutes warning Notification (simulated as immediate notification for testing/prototype purposes)
        \App\Models\Notification::create([
            'user_id' => $user->id,
            'reservation_id' => $reservation->id,
            'title' => 'Confirmación de Asistencia (10 min antes)',
            'message' => 'Tu reserva inicia en 10 minutos. ¿Confirmas que asistirás al cubículo?',
            'type' => 'attendance_check',
        ]);

        // Laravel Mail Integration Structure Ready (uncomment & configure in production)
        try {
            // \Mail::to($user->email)->send(new \App\Mail\ReservationConfirmedMail($reservation));
        } catch (\Exception $e) {
            // Silence email errors in local prototype environment
        }

        return redirect()->back()->with('success', 'Cubículo reservado con éxito.');
    }

    /**
     * Cancel the specified reservation.
     */
    public function cancel(Reservation $reservation)
    {
        $user = Auth::user();

        // Authorization check: student can only cancel their own.
        if ($user->role === 'student' && $reservation->user_id !== $user->id) {
            return redirect()->back()->with('error', 'No tienes permiso para cancelar esta reserva.');
        }

        // Update reservation status to 'cancelada'
        $reservation->update(['status' => 'cancelada']);

        return redirect()->back()->with('success', 'La reserva ha sido cancelada correctamente.');
    }
}
