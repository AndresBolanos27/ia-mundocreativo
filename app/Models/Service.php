<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'schedules',
        'payment_methods',
        'methodology',
        'image_path'
    ];
}
