<?php

namespace Modules\Admin\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class AdminModel extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'admins';


    protected $fillable = [
        'full_name',
        'username',
        'email',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
    ];


    protected $casts = [
        'password' => 'hashed',
    ];
}
