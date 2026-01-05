<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembicara extends Model
{
    protected $table = 'PEMBICARA';
    protected $primaryKey = 'ID_PEMBICARA';
    public $timestamps = false;
    protected $fillable = [
        'ID_SEMINAR',
        'NAMA_PEMBICARA',
        'KEAHLIAN',
        'INSTITUSI',
    ];

    public function seminar()
    {
        return $this->belongsTo(Seminar::class, 'ID_SEMINAR', 'ID_SEMINAR');
    }
}
