<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ebook extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul', 
        'tahun_terbit', 
        'harga_1_bulan', 
        'harga_12_bulan', 
        'harga_permanen', 
        'penerbit_id', 
        'persentase_royalti', 
        'cover', 
        'link_ebook', 
        'sinopsis',
        'penulis_id',
        'naskah_id'
    ];

    public function penerbit()
    {
        return $this->belongsTo(Penerbit::class);
    }

    public function penulis()
    {
        return $this->belongsTo(Penulis::class, 'penulis_id'); // Penulis di-relasikan menggunakan penulis_id
    }
public function naskah()
{
    return $this->belongsTo(Naskah::class);
}

}
