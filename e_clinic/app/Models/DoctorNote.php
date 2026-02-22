<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorNote extends Model
{
    use HasFactory;

    protected $fillable = ['doctor_id', 'title', 'content'];

    protected $casts = [
        'title'   => 'encrypted',
        'content' => 'encrypted',
    ];
}
