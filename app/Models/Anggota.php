<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas'; // opsional, tapi bagus buat jelas

    protected $fillable = [
        'user_id',
        'kelas',
        'jurusan',
        'telp'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
