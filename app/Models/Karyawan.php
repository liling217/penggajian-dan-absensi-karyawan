<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Karyawan extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'karyawan';
    protected $primaryKey = 'id_karyawan';

    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'gaji_pokok',
        'tunjangan',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_karyawan', 'id_karyawan');
    }

    public function lemburCuti()
    {
        return $this->hasMany(LemburCuti::class, 'id_karyawan', 'id_karyawan');
    }

    public function penggajian()
    {
        return $this->hasMany(Penggajian::class, 'id_karyawan', 'id_karyawan');
    }
}
