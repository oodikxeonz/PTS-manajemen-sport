<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    protected $table = 'alat'; // ganti sesuai nama tabel yang ada di DB

    protected $fillable = [
        'nama_alat',
        'stok',
        'gambar',
        'status',
    ];

    public function forms()
    {
        return $this->hasMany(Form::class);
    }
}

