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
        'name',
        'email',
        'password',
        'phone',
        'avatar_path',
        'status',
        'remember_token',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];
}
