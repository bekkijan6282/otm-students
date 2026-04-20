<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\Request;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'full_name',
        'region_id',
        'district_id',
        'maxalla_id',
        'university_id',
        'status_id',
        'phone_number',
        'edu_type',
        'speciality',
        'pinfl',
        'passport_serial',
        'f_name',
        'l_name',
        'm_name',
        'degree_name',
        'edu_form_name',
        'diploma_given_date',
        'birthday',
        'gender',
        'hudud',
        'tuman',
        'otm_nomi',
        'otm_hududi',
        'is_other_otm',
        'company_stir',
        'company_name',
        'rank',
        'is_self_employed',
        'is_entrepreneur',
        'is_employer',
    ];

    public function scopeFilter($query, Request $request) {
        $viloyatId = $request->viloyat_id ?? null;
        $tumanId = $request->tuman_id ?? null;
        $maxallaId = $request->maxalla_id ?? null;
        $universityId = $request->university_id ?? null;
        $status = $request->status ?? null;

        $query->when($viloyatId, function ($query, $viloyatId) {
            return $query->where('region_id', $viloyatId);
        })->when($tumanId, function ($query, $tumanId) {
            return $query->where('district_id', $tumanId);
        })->when($maxallaId, function ($query, $maxallaId) {
            return $query->where('maxalla_id', $maxallaId);
        })->when($universityId, function ($query, $universityId) {
            return $query->where('university_id', $universityId);
        })->when($status, function($query, $status) {
            if ($status === 'self_employed') {
                return $query->where('is_self_employed', true);
            }
            if ($status === 'is_employed') {
                return $query->where('is_employer', true);
            }
            if ($status === 'not_employed') {
                return $query->where(['is_employer' => false, 'is_self_employed' => false]);
            }

        })->when($request->search, function (Builder $query, string $search) {
            return $query->where('full_name', 'ilike', '%' . $search . '%')->orWhere('pinfl', 'ilike', '%' . $search . '%');
        });
    }

    public function viloyat(): BelongsTo
    {
        return $this->belongsTo(Viloyat::class, 'region_id', 'id');
    }

    public function tuman(): BelongsTo
    {
        return $this->belongsTo(Tuman::class, 'district_id', 'id');
    }

    public function maxalla(): BelongsTo
    {
        return $this->belongsTo(Maxalla::class, 'maxalla_id', 'id');
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class, 'university_id', 'id');
    }

    public function jobHistory(): HasOne
    {
        return $this->hasOne(StudentJobHistory::class, 'student_id', 'id');
    }

}
