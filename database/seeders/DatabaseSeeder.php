<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;
use App\Models\Absensi;
use App\Models\LemburCuti;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create HRD / Admin
        $admin = Karyawan::create([
            'nip' => 'HRD001',
            'nama' => 'Dewi Lestari (HRD)',
            'jabatan' => 'HRD Manager',
            'gaji_pokok' => 8500000,
            'tunjangan' => 1500000,
            'email' => 'admin@penggajian.com',
            'password' => Hash::make('admin'),
            'role' => 'admin',
        ]);

        // 2. Create Employees (Karyawan)
        $emp1 = Karyawan::create([
            'nip' => 'KAY001',
            'nama' => 'Budi Santoso',
            'jabatan' => 'Senior Developer',
            'gaji_pokok' => 7000000,
            'tunjangan' => 1000000,
            'email' => 'budi@penggajian.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);

        $emp2 = Karyawan::create([
            'nip' => 'KAY002',
            'nama' => 'Siti Aminah',
            'jabatan' => 'UX Designer',
            'gaji_pokok' => 5500000,
            'tunjangan' => 800000,
            'email' => 'siti@penggajian.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);

        // 3. Create Attendance Logs (Absensi) for May 2026 (from May 1st to May 26th)
        $startDate = Carbon::create(2026, 5, 1);
        $endDate = Carbon::create(2026, 5, 26);

        $employees = [$emp1, $emp2];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            // Skip weekends
            if ($date->isWeekend()) {
                continue;
            }

            foreach ($employees as $emp) {
                // If Siti Aminah is on Cuti on May 11th and 12th, record Cuti and no checkin times
                if ($emp->id_karyawan == $emp2->id_karyawan && in_array($date->day, [11, 12])) {
                    Absensi::create([
                        'id_karyawan' => $emp->id_karyawan,
                        'tanggal' => $date->format('Y-m-d'),
                        'jam_masuk' => null,
                        'jam_keluar' => null,
                        'status_kehadiran' => 'Cuti',
                        'menit_terlambat' => 0,
                    ]);
                    continue;
                }

                // Randomize jam masuk: normal is 07:45 - 08:00. Occasionally late
                $isLate = false;
                $lateMinutes = 0;
                
                // Let Budi be late on May 8 (18 mins) and May 19 (32 mins)
                if ($emp->id_karyawan == $emp1->id_karyawan && $date->day == 8) {
                    $jamMasukStr = '08:18:00';
                    $isLate = true;
                    $lateMinutes = 18;
                } elseif ($emp->id_karyawan == $emp1->id_karyawan && $date->day == 19) {
                    $jamMasukStr = '08:32:00';
                    $isLate = true;
                    $lateMinutes = 32;
                }
                // Let Siti be late on May 15 (14 mins)
                elseif ($emp->id_karyawan == $emp2->id_karyawan && $date->day == 15) {
                    $jamMasukStr = '08:14:00';
                    $isLate = true;
                    $lateMinutes = 14;
                } else {
                    // Random on-time clock-in (07:45 - 07:59)
                    $minute = rand(45, 59);
                    $jamMasukStr = "07:$minute:00";
                }

                // Clock-out time (between 17:00 and 17:30)
                $outMin = rand(0, 30);
                $jamKeluarStr = "17:$outMin:00";

                Absensi::create([
                    'id_karyawan' => $emp->id_karyawan,
                    'tanggal' => $date->format('Y-m-d'),
                    'jam_masuk' => $jamMasukStr,
                    'jam_keluar' => $jamKeluarStr,
                    'status_kehadiran' => 'Hadir',
                    'menit_terlambat' => $lateMinutes,
                ]);
            }
        }

        // 4. Create Leave & Overtime requests
        LemburCuti::create([
            'id_karyawan' => $emp1->id_karyawan,
            'jenis' => 'Lembur',
            'durasi' => 4, // 4 hours
            'status_persetujuan' => 'Disetujui',
            'keterangan' => 'Menyelesaikan deployment server dan backup database mingguan.',
            'bukti' => null,
        ]);

        LemburCuti::create([
            'id_karyawan' => $emp1->id_karyawan,
            'jenis' => 'Lembur',
            'durasi' => 2, // 2 hours
            'status_persetujuan' => 'Pending',
            'keterangan' => 'Bug fixing pada modul payroll.',
            'bukti' => null,
        ]);

        LemburCuti::create([
            'id_karyawan' => $emp2->id_karyawan,
            'jenis' => 'Cuti',
            'durasi' => 2, // 2 days
            'status_persetujuan' => 'Disetujui',
            'keterangan' => 'Acara pernikahan adik kandung di Bandung.',
            'bukti' => 'bukti_cuti_siti.png',
        ]);

        LemburCuti::create([
            'id_karyawan' => $emp2->id_karyawan,
            'jenis' => 'Cuti',
            'durasi' => 1,
            'status_persetujuan' => 'Ditolak',
            'keterangan' => 'Liburan ke pantai bersama teman.',
            'bukti' => null,
        ]);
    }
}
