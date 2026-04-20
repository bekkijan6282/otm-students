<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    const ROLES = [
        ['name' => 'superadmin', 'display_name' => 'Superadmin'],
        ['name' => 'viloyat_admin', 'display_name' => 'Viloyat Admini'],
        ['name' => 'university_rector', 'display_name' => 'Universitet Rektori'],
        ['name' => 'university_moderator', 'display_name' => 'Universitet Moderatori'],
        ['name' => 'faculty_moderator', 'display_name' => 'Fakultet Moderatori'],
        ['name' => 'viloyat_hokim', 'display_name' => 'Viloyat Hokimi'],
        ['name' => 'tuman_hokim', 'display_name' => 'Tuman Hokimi'],
        ['name' => 'hokim_yordamchi', 'display_name' => 'Hokimi Yordamchisi'],
        ['name' => 'viloyat_hokimining_yoshlar_buyicha_urinbosari', 'display_name' => 'Viloyat hokimining yoshlar bo\'yicha o\'rinbosari'],
        ['name' => 'tuman_hokimining_yoshlar_buyicha_urinbosari', 'display_name' => 'Tuman hokimining yoshlar bo\'yicha o\'rinbosari'],
        ['name' => 'otm_boshqarma', 'display_name' => 'OTM boshqarma'],
    ];

    protected $fillable = ['name', 'display_name'];
}
