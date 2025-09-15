<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiEbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', // Menambahkan user_id untuk menyimpan id dari pembaca atau pelanggan
        'role_user', // Menambahkan role_user untuk menyimpan tipe pengguna (pembaca/pelanggan)
        'ebook_id', 
        'penerbit_id', 
        'jumlah_1_bulan', 
        'jumlah_12_bulan', 
        'jumlah_permanen', 
        'bukti_pembayaran', 
        'total_harga', 
        'status'
    ];

    // Relasi ke Ebook
    public function ebook()
    {
        return $this->belongsTo(Ebook::class);
    }

    // Relasi ke Penerbit
    public function penerbit()
    {
        return $this->belongsTo(Penerbit::class);
    }

    // Relasi dinamis ke pengguna (pembaca atau pelanggan)
    public function user()
    {
        // Cek role_user, jika 'pembaca' maka gunakan model Pembaca, jika tidak gunakan model Pelanggan
        if ($this->role_user === 'pembaca') {
            return $this->belongsTo(Pembaca::class, 'user_id');
        } else {
            return $this->belongsTo(Pelanggan::class, 'user_id');
        }
    }
}
