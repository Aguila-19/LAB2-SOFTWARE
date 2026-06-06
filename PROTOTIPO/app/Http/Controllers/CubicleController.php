<?php

namespace App\Http\Controllers;

use App\Models\Cubicle;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CubicleController extends Controller
{
    /**
     * Display a listing of cubicles.
     */
    public function index(Request $request)
    {
        $query = Cubicle::query();

        // Apply capacity filter (if student enters capacity, check if the cubicle can hold it)
        if ($request->has('capacity') && $request->capacity != '') {
            $capacity = (int) $request->capacity;
            $query->where('min_capacity', '<=', $capacity)
                  ->where('max_capacity', '>=', $capacity);
        }

        // Apply date/time filters to exclude cubicles that have overlapping active reservations
        if ($request->has('date') && $request->date != '' && 
            $request->has('start_time') && $request->start_time != '' && 
            $request->has('end_time') && $request->end_time != '') {
            
            $date = $request->date;
            $start = $request->start_time;
            $end = $request->end_time;

            // Exclude cubicles that have an active reservation in this slot
            $query->whereNotExists(function ($q) use ($date, $start, $end) {
                $q->select(\DB::raw(1))
                  ->from('reservations')
                  ->whereRaw('reservations.cubicle_id = cubicles.id')
                  ->where('reservations.status', 'activa')
                  ->where('reservations.reservation_date', $date)
                  ->where(function ($sub) use ($start, $end) {
                      $sub->where('reservations.start_time', '<', $end)
                           ->where('reservations.end_time', '>', $start);
                  });
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        $cubicles = $query->orderBy('name')->get();

        return Inertia::render('Cubicles/Index', [
            'cubicles' => $cubicles,
            'filters' => $request->only(['capacity', 'status', 'search', 'date', 'start_time', 'end_time']),
        ]);
    }

    /**
     * Store a newly created cubicle in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:cubicles,name',
            'location' => 'required|string|max:255',
            'min_capacity' => 'required|integer|min:3|max:10',
            'max_capacity' => 'required|integer|min:3|max:10|gte:min_capacity',
            'status' => 'required|in:disponible,ocupado,mantenimiento',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'El nombre del cubículo es obligatorio.',
            'name.unique' => 'Ya existe un cubículo con este nombre.',
            'location.required' => 'La ubicación es obligatoria.',
            'min_capacity.required' => 'La capacidad mínima es obligatoria.',
            'min_capacity.integer' => 'La capacidad mínima debe ser un número entero.',
            'min_capacity.min' => 'La capacidad mínima permitida es de 3 estudiantes.',
            'min_capacity.max' => 'La capacidad mínima no puede superar 10 estudiantes.',
            'max_capacity.required' => 'La capacidad máxima es obligatoria.',
            'max_capacity.integer' => 'La capacidad máxima debe ser un número entero.',
            'max_capacity.min' => 'La capacidad máxima debe ser al menos 3 estudiantes.',
            'max_capacity.max' => 'La capacidad máxima permitida es de 10 estudiantes.',
            'max_capacity.gte' => 'La capacidad máxima debe ser mayor o igual a la capacidad mínima.',
            'status.required' => 'El estado es obligatorio.',
            'status.in' => 'El estado seleccionado no es válido.',
        ]);

        Cubicle::create($request->all());

        return redirect()->back()->with('success', 'Cubículo creado exitosamente.');
    }

    /**
     * Update the specified cubicle in storage.
     */
    public function update(Request $request, Cubicle $cubicle)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:cubicles,name,' . $cubicle->id,
            'location' => 'required|string|max:255',
            'min_capacity' => 'required|integer|min:3|max:10',
            'max_capacity' => 'required|integer|min:3|max:10|gte:min_capacity',
            'status' => 'required|in:disponible,ocupado,mantenimiento',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'El nombre del cubículo es obligatorio.',
            'name.unique' => 'Ya existe otro cubículo con este nombre.',
            'location.required' => 'La ubicación es obligatoria.',
            'min_capacity.required' => 'La capacidad mínima es obligatoria.',
            'min_capacity.integer' => 'La capacidad mínima debe ser un número entero.',
            'min_capacity.min' => 'La capacidad mínima permitida es de 3 estudiantes.',
            'min_capacity.max' => 'La capacidad mínima no puede superar 10 estudiantes.',
            'max_capacity.required' => 'La capacidad máxima es obligatoria.',
            'max_capacity.integer' => 'La capacidad máxima debe ser un número entero.',
            'max_capacity.min' => 'La capacidad máxima debe ser al menos 3 estudiantes.',
            'max_capacity.max' => 'La capacidad máxima permitida es de 10 estudiantes.',
            'max_capacity.gte' => 'La capacidad máxima debe ser mayor o igual a la capacidad mínima.',
            'status.required' => 'El estado es obligatorio.',
            'status.in' => 'El estado seleccionado no es válido.',
        ]);

        $cubicle->update($request->all());

        return redirect()->back()->with('success', 'Cubículo actualizado exitosamente.');
    }

    /**
     * Remove the specified cubicle from storage.
     */
    public function destroy(Cubicle $cubicle)
    {
        $cubicle->delete();

        return redirect()->back()->with('success', 'Cubículo eliminado exitosamente.');
    }

    /**
     * Change the status of the cubicle directly.
     */
    public function changeStatus(Request $request, Cubicle $cubicle)
    {
        $request->validate([
            'status' => 'required|in:disponible,ocupado,mantenimiento'
        ]);

        $cubicle->update(['status' => $request->status]);

        return redirect()->back()->with('success', "Estado del cubículo cambiado a '{$request->status}' exitosamente.");
    }
}
