<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Penulis extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_penulis'; // Menggunakan 'id_penulis' sebagai primary key

    protected $fillable = [
        'usernamepenulis',
        'passwordpenulis',
        'namapenulis',
        'alamatpenulis',
        'noteleponpenulis',
        'emailpenulis'
    ];


    protected $hidden = [
        'passwordpenulis',
    ];
    public function setPasswordAttribute($password)
    {
        $this->attributes['passwordpenulis'] = Hash::make($password);
    }
    public function ebooks()
    {
        return $this->hasMany(Ebook::class, 'penulis_id');
    }

    public $timestamps = false;
}