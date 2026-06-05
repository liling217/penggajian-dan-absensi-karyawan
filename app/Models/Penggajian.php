<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penggajian extends Model
{
    use HasFactory;

    protected $table = 'penggajian';
    protected $primaryKey = 'id_gaji';

    protected $fillable = [
        'id_karyawan',
        'periode_bulan',
        'total_lembur',
        'potongan_terlambat',
        'potongan_bpjs',
        'gaji_bersih',
        'status_bayar',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}
