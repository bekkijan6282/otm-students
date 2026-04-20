<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class University extends Model
{
    use HasFactory;

    protected $fillable = ['viloyat_id', 'tuman_id', 'name', 'address', 'phone_number','otm_code', 'type', 'ownership_type'];

    public function scopeFilter($query, Request $request)
    {
        $query->when($request->has('viloyat_id'), function (Builder $q, string $viloyat_id) {
            $q->where('viloyat_id', $viloyat_id);
        });
    }

    public function viloyat(): BelongsTo {
        return $this->belongsTo(Viloyat::class, 'viloyat_id', 'id');
    }

    public function tuman(): BelongsTo {
        return $this->belongsTo(Tuman::class, 'tuman_id', 'id');
    }
}
