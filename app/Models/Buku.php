<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory ;

    protected $table = 'bukus';
    protected $tprimaryKey = 'id_buku';

    protected $fillable = [
        'id_buku',
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
        'sampul'
    ];
}
