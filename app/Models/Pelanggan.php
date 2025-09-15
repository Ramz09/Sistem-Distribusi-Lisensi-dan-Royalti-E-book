<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Pelanggan extends Model
{
    use HasFactory;

    protected $fillable = [
        'username_pelanggan',
        'password_pelanggan',
        'email_pelanggan',
        'nama_pelanggan', // Tambahkan kolom ini
    ];

    
}
