<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentIntegrationTime extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_active',
        'updated_time',
    ];
}
