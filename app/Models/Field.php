<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;

    protected $table = 'fields';
    protected $primaryKey = 'field_id';

    protected $fillable = [
        'name',
        'description',
        'price_per_hour',
        'image',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'field_id', 'field_id');
    }
}