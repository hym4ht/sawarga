<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins';
    protected $fillable = ['nama_lengkap', 'username', 'password', 'role', 'status', 'no_hp'];
    protected $hidden = ['password'];
}
