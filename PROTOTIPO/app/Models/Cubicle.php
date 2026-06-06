<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cubicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'min_capacity',
        'max_capacity',
        'status',
        'description',
    ];

    /**
     * Get the reservations for this cubicle.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
