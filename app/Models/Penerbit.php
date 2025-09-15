<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Penerbit extends Model
{
    use HasFactory;

    protected $fillable = [
        'username',
        'nama_penerbit',
        'alamat_penerbit',
        'no_telepon_penerbit',
        'email_penerbit',
        'password_penerbit',
    ];

    public function setPasswordAttribute($password)
    {
        $this->attributes['password_penerbit'] = Hash::make($password);
    }
    
    
}