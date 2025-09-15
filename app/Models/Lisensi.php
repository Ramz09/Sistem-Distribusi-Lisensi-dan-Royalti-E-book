<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lisensi extends Model
{
    use HasFactory;

    protected $table = 'lisensi'; // Menentukan nama tabel

    protected $fillable = [
        'transaksi_id',
        'user_id',  // ID pengguna (pembaca atau pelanggan)
        'role_user', // Menyimpan role untuk mengetahui tipe pengguna (pembaca/pelanggan)
        'ebook_id',
        'link_ebook',
        'waktu_mulai', 
        'waktu_berakhir', 
        'status',
        'durasi', 
        'jumlah',
    ];

    // Casting waktu_mulai dan waktu_berakhir ke format datetime
    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_berakhir' => 'datetime',
    ];

    // Relasi ke transaksi ebook
    public function transaksi()
    {
        return $this->belongsTo(TransaksiEbook::class, 'transaksi_id');
    }

    // Relasi dinamis ke pengguna (bisa pembaca atau pelanggan)
    public function user()
    {
        // Jika role_user adalah 'pembaca', relasi ke model Pembaca
        if ($this->role_user === 'pembaca') {
            return $this->belongsTo(Pembaca::class, 'user_id');
        } 
        // Jika role_user adalah 'pelanggan', relasi ke model Pelanggan
        else {
            return $this->belongsTo(Pelanggan::class, 'user_id');
        }
    }

    // Relasi ke ebook
    public function ebook()
    {
        return $this->belongsTo(Ebook::class, 'ebook_id');
    }
}
