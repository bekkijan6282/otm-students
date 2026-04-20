<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'full_name',
        'email',
        'username',
        'password',
        'viloyat_id',
        'tuman_id',
        'maxalla_id',
        'dean_office_id',
        'university_faculty_id',
        'sector',
        'university_id',
        'phone_number',
        'passport_pin',
        'passport_serial',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function tuman(): BelongsTo
    {
        return $this->belongsTo(Tuman::class, 'tuman_id', 'id');
    }

    public function viloyat(): BelongsTo
    {
        return $this->belongsTo(Viloyat::class, 'viloyat_id', 'id');
    }

    public function maxalla(): BelongsTo
    {
        return $this->belongsTo(Maxalla::class, 'maxalla_id', 'id');
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class, 'university_id', 'id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id');
    }
}
