<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'PESERTA';
    protected $primaryKey = 'ID_PESERTA';
    public $timestamps = false;
    protected $fillable = [
        'NAMA_PESERTA',
        'EMAIL',
        'NO_HP',
        'INSTANSI',
    ];

    public function seminars()
    {
        return $this->belongsToMany(Seminar::class, 'PENDAFTARAN', 'ID_PESERTA', 'ID_SEMINAR', 'ID_PESERTA', 'ID_SEMINAR');
    }
}
