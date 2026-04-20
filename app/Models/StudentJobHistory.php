<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentJobHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'self_employed_data',
        'employed_data',
        'entrepreneur_data',
        'diploma_data',
    ];
}
