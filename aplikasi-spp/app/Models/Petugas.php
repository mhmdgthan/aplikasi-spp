<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    use HasFactory;

    protected $table = 'petugas';

    protected $fillable = [
        'username',
        'password',
        'nama_petugas',
        'level'
    ];

    protected $hidden = [
        'password',
    ];
    
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_petugas');
    }
}