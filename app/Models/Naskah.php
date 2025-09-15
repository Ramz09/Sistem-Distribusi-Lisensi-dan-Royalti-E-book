<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Naskah extends Model
{
    use HasFactory;

    protected $fillable = [
        'penulis_id', 
        'judul', 
        'naskah', 
        'link_ebook', 
        'penerbit_id' // Tambahkan penerbit_id di sini
    ];

    public function penulis()
    {
        return $this->belongsTo(Penulis::class, 'penulis_id');
    }

    public function penerbit()
    {
        return $this->belongsTo(Penerbit::class, 'penerbit_id');
    }

    public function ebook()
{
    return $this->hasOne(Ebook::class);
}
}
