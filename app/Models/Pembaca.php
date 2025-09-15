<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pembaca extends Authenticatable
{
    use HasFactory;

    protected $table = 'pembaca';

    protected $fillable = [
        'username_pembaca',
        'nama_pembaca',
        'email_pembaca',
        'password_pembaca',
    ];

    // Agar password di-hash secara otomatis ketika disimpan
    public function setPasswordPembacaAttribute($value)
    {
        $this->attributes['password_pembaca'] = bcrypt($value);
    }

    
}
