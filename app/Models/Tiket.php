<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $table = 'TIKET';
    protected $primaryKey = 'ID_TIKET';
    public $timestamps = false;
    protected $fillable = [
        'ID_SEMINAR',
        'JENIS_TIKET',
        'HARGA',
        'FASILITAS',
    ];

    public function seminar()
    {
        return $this->belongsTo(Seminar::class, 'ID_SEMINAR', 'ID_SEMINAR');
    }
}
