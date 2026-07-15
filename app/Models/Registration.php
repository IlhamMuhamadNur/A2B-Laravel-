<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'category',
        'mentor_name',
        'captain_name',
        'member_1',
        'member_2',
        'member_3',
    ];
}
