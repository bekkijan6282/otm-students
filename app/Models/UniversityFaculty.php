<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UniversityFaculty extends Model
{
    use HasFactory;

    protected $fillable = ['dean_office_id', 'faculty_name'];

    public function deanOffice(): BelongsTo
    {
        return $this->belongsTo(Deanoffice::class, 'dean_office_id','id');
    }
}
