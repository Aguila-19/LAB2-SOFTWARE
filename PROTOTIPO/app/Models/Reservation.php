<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cubicle_id',
        'full_name',
        'career',
        'student_code',
        'phone',
        'reason',
        'reservation_date',
        'start_time',
        'end_time',
        'students_quantity',
        'status',
        'attendance_confirmed',
    ];

    /**
     * Get the user who made the reservation.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cubicle that is reserved.
     */
    public function cubicle()
    {
        return $this->belongsTo(Cubicle::class);
    }
}
