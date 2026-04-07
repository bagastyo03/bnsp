<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_daftar';
    protected $guarded = [];

    public function peserta() {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id_peserta');
    }

    public function jurusan() {
        return $this->belongsTo(Jurusan::class, 'kd_jurusan', 'kd_jurusan');
    }
}
