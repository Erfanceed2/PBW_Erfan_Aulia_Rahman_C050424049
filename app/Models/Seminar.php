<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    protected $table = 'SEMINAR';
    protected $primaryKey = 'ID_SEMINAR';
    public $timestamps = false;
    protected $fillable = [
        'JUDUL_SEMINAR',
        'TEMA',
        'TANGGAL',
        'LOKASI',
    ];

    public function pembicara()
    {
        return $this->hasMany(Pembicara::class, 'ID_SEMINAR', 'ID_SEMINAR');
    }

    public function tiket()
    {
        return $this->hasMany(Tiket::class, 'ID_SEMINAR', 'ID_SEMINAR');
    }

    public function peserta()
    {
        return $this->belongsToMany(Peserta::class, 'PENDAFTARAN', 'ID_SEMINAR', 'ID_PESERTA', 'ID_SEMINAR', 'ID_PESERTA');
    }
}
