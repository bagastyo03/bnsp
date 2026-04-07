<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $primaryKey = 'kd_jurusan';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    public function pesertas() {
        return $this->hasMany(Peserta::class, 'kd_jurusan', 'kd_jurusan');
    }

    public function pendaftarans() {
        return $this->hasMany(Pendaftaran::class, 'kd_jurusan', 'kd_jurusan');
    }
}
