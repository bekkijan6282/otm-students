<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maxalla extends Model
{
    use HasFactory;

    protected $fillable = ['tuman_id', 'name', 'code'];
}
