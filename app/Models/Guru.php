<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = ['nama', 'nip'];

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'wali_guru_id');
    }
}
