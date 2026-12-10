<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = ['nim', 'nama', 'prodi'];

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }
}