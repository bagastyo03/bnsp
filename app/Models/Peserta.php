<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_peserta';
    protected $guarded = [];

    public function jurusan() {
        return $this->belongsTo(Jurusan::class, 'kd_jurusan', 'kd_jurusan');
    }

    public function pendaftarans() {
        return $this->hasMany(Pendaftaran::class, 'id_peserta', 'id_peserta');
    }

    public function user() {
        return $this->hasOne(User::class, 'id_peserta', 'id_peserta');
    }
}
