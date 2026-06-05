<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\LemburCuti;
use App\Models\Penggajian;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    /**
     * Display the employee dashboard.
     */
    public function dashboard()
    {
        $karyawan = Auth::user();
        $today = Carbon::today()->format('Y-m-d');
        $currentMonth = Carbon::now()->format('Y-m');

        // Today's attendance
        $attendanceToday = Absensi::where('id_karyawan', $karyawan->id_karyawan)
            ->where('tanggal', $today)
            ->first();

        // Monthly stats calculations
        $attendancesThisMonth = Absensi::where('id_karyawan', $karyawan->id_karyawan)
            ->where('tanggal', 'like', $currentMonth . '%')
            ->get();

        $daysPresent = $attendancesThisMonth->where('status_kehadiran', 'Hadir')->count();
        $totalLateMinutes = $attendancesThisMonth->sum('menit_terlambat');

        // Approved Leaves & Overtime
        $requestsThisMonth = LemburCuti::where('id_karyawan', $karyawan->id_karyawan)
            ->where('created_at', 'like', $currentMonth . '%')
            ->where('status_persetujuan', 'Disetujui')
            ->get();

        $approvedLeaveDays = $requestsThisMonth->where('jenis', 'Cuti')->sum('durasi');
        $approvedOvertimeHours = $requestsThisMonth->where('jenis', 'Lembur')->sum('durasi');

        // Latest Payroll record
        $latestPayroll = Penggajian::where('id_karyawan', $karyawan->id_karyawan)
            ->orderBy('periode_bulan', 'desc')
            ->first();

        return view('employee.dashboard', compact(
            'karyawan',
            'attendanceToday',
            'daysPresent',
            'totalLateMinutes',
            'approvedLeaveDays',
            'approvedOvertimeHours',
            'latestPayroll'
        ));
    }

    /**
     * Handle clock in.
     */
    public function clockIn(Request $request)
    {
        $karyawan = Auth::user();
        $today = Carbon::today()->format('Y-m-d');
        $now = Carbon::now();

        // Check if already clocked in today
        $existing = Absensi::where('id_karyawan', $karyawan->id_karyawan)
            ->where('tanggal', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah melakukan absen masuk hari ini.');
        }

        // Calculate late minutes (office starts at 08:00)
        $officeStart = Carbon::today()->setTime(8, 0, 0);
        $lateMinutes = 0;
        if ($now->gt($officeStart)) {
            $lateMinutes = $now->diffInMinutes($officeStart);
        }

        Absensi::create([
            'id_karyawan' => $karyawan->id_karyawan,
            'tanggal' => $today,
            'jam_masuk' => $now->format('H:i:s'),
            'jam_keluar' => null,
            'status_kehadiran' => 'Hadir',
            'menit_terlambat' => $lateMinutes,
        ]);

        $message = 'Absen masuk berhasil direkam pada ' . $now->format('H:i') . '.';
        if ($lateMinutes > 0) {
            $message .= ' Terlambat ' . $lateMinutes . ' menit.';
        }

        return back()->with('success', $message);
    }

    /**
     * Handle clock out.
     */
    public function clockOut(Request $request)
    {
        $karyawan = Auth::user();
        $today = Carbon::today()->format('Y-m-d');
        $now = Carbon::now();

        $attendance = Absensi::where('id_karyawan', $karyawan->id_karyawan)
            ->where('tanggal', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Anda harus melakukan absen masuk terlebih dahulu.');
        }

        if ($attendance->jam_keluar) {
            return back()->with('error', 'Anda sudah melakukan absen pulang hari ini.');
        }

        $attendance->update([
            'jam_keluar' => $now->format('H:i:s'),
        ]);

        return back()->with('success', 'Absen pulang berhasil direkam pada ' . $now->format('H:i') . '. Terima kasih atas kerja keras Anda hari ini!');
    }

    /**
     * List all leave/overtime requests.
     */
    public function cutiLemburIndex()
    {
        $karyawan = Auth::user();
        $requests = LemburCuti::where('id_karyawan', $karyawan->id_karyawan)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employee.cuti_lembur', compact('karyawan', 'requests'));
    }

    /**
     * Store a new leave/overtime request.
     */
    public function storeCutiLembur(Request $request)
    {
        $karyawan = Auth::user();

        $request->validate([
            'jenis' => ['required', 'in:Lembur,Cuti'],
            'durasi' => ['required', 'integer', 'min:1'],
            'keterangan' => ['required', 'string', 'max:500'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $buktiPath = 'uploads/' . $filename;
        }

        LemburCuti::create([
            'id_karyawan' => $karyawan->id_karyawan,
            'jenis' => $request->jenis,
            'durasi' => $request->durasi,
            'status_persetujuan' => 'Pending',
            'keterangan' => $request->keterangan,
            'bukti' => $buktiPath,
        ]);

        return redirect()->route('employee.cutilembur.index')
            ->with('success', 'Permohonan ' . $request->jenis . ' berhasil diajukan dan sedang menunggu verifikasi.');
    }

    /**
     * Display payroll history list.
     */
    public function gajiIndex()
    {
        $karyawan = Auth::user();
        $payrolls = Penggajian::where('id_karyawan', $karyawan->id_karyawan)
            ->orderBy('periode_bulan', 'desc')
            ->get();

        return view('employee.gaji', compact('karyawan', 'payrolls'));
    }

    /**
     * Display printable individual slip gaji.
     */
    public function gajiDetail($id)
    {
        $karyawan = Auth::user();
        $gaji = Penggajian::with('karyawan')
            ->where('id_karyawan', $karyawan->id_karyawan)
            ->where('id_gaji', $id)
            ->firstOrFail();

        return view('employee.gaji_slip', compact('gaji'));
    }
}
