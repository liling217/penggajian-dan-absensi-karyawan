<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LemburCuti extends Model
{
    use HasFactory;

    protected $table = 'lembur_cuti';
    protected $primaryKey = 'id_pengajuan';

    protected $fillable = [
        'id_karyawan',
        'jenis',
        'durasi',
        'status_persetujuan',
        'keterangan',
        'bukti',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}
