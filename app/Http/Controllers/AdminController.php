<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Absensi;
use App\Models\LemburCuti;
use App\Models\Penggajian;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display the HRD Dashboard.
     */
    public function dashboard()
    {
        $today = Carbon::today()->format('Y-m-d');
        $currentMonth = Carbon::now()->format('Y-m');

        $totalEmployees = Karyawan::where('role', 'karyawan')->count();
        
        $presentToday = Absensi::where('tanggal', $today)
            ->where('status_kehadiran', 'Hadir')
            ->count();
            
        $pendingRequests = LemburCuti::where('status_persetujuan', 'Pending')->count();
        
        $monthlyPayrollExpense = Penggajian::where('periode_bulan', $currentMonth)
            ->where('status_bayar', 'Dibayar')
            ->sum('gaji_bersih');

        // Recent Leave & Overtime requests
        $recentRequests = LemburCuti::with('karyawan')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalEmployees',
            'presentToday',
            'pendingRequests',
            'monthlyPayrollExpense',
            'recentRequests'
        ));
    }

    /**
     * CRUD: Employee List.
     */
    public function employeeIndex()
    {
        $employees = Karyawan::where('role', 'karyawan')
            ->orderBy('nip', 'asc')
            ->get();
        return view('admin.karyawan_index', compact('employees'));
    }

    /**
     * CRUD: Store a new employee.
     */
    public function employeeStore(Request $request)
    {
        $request->validate([
            'nip' => ['required', 'string', 'max:20', 'unique:karyawan,nip'],
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:50'],
            'gaji_pokok' => ['required', 'integer', 'min:0'],
            'tunjangan' => ['required', 'integer', 'min:0'],
            'email' => ['required', 'email', 'unique:karyawan,email'],
            'password' => ['required', 'string', 'min:4'],
        ]);

        Karyawan::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan' => $request->tunjangan,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'karyawan',
        ]);

        return redirect()->route('admin.karyawan.index')
            ->with('success', 'Karyawan ' . $request->nama . ' berhasil didaftarkan.');
    }

    /**
     * CRUD: Update employee details.
     */
    public function employeeUpdate(Request $request, $id)
    {
        $employee = Karyawan::findOrFail($id);

        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:50'],
            'gaji_pokok' => ['required', 'integer', 'min:0'],
            'tunjangan' => ['required', 'integer', 'min:0'],
            'email' => ['required', 'email', 'unique:karyawan,email,' . $id . ',id_karyawan'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        $data = [
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'gaji_pokok' => $request->gaji_pokok,
            'tunjangan' => $request->tunjangan,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $employee->update($data);

        return redirect()->route('admin.karyawan.index')
            ->with('success', 'Data karyawan ' . $request->nama . ' berhasil diperbarui.');
    }

    /**
     * CRUD: Delete an employee.
     */
    public function employeeDestroy($id)
    {
        $employee = Karyawan::findOrFail($id);
        $name = $employee->nama;
        $employee->delete();

        return redirect()->route('admin.karyawan.index')
            ->with('success', 'Data karyawan ' . $name . ' berhasil dihapus dari sistem.');
    }

    /**
     * Verification list for Cuti / Lembur requests.
     */
    public function verificationIndex()
    {
        $requests = LemburCuti::with('karyawan')
            ->orderByRaw("FIELD(status_persetujuan, 'Pending', 'Disetujui', 'Ditolak')")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.verifikasi', compact('requests'));
    }

    /**
     * Approve Cuti / Lembur request.
     */
    public function approveRequest($id)
    {
        $request = LemburCuti::findOrFail($id);
        $request->update(['status_persetujuan' => 'Disetujui']);

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Pengajuan ' . $request->jenis . ' oleh ' . $request->karyawan->nama . ' telah DISETUJUI.');
    }

    /**
     * Reject Cuti / Lembur request.
     */
    public function rejectRequest($id)
    {
        $request = LemburCuti::findOrFail($id);
        $request->update(['status_persetujuan' => 'Ditolak']);

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Pengajuan ' . $request->jenis . ' oleh ' . $request->karyawan->nama . ' telah DITOLAK.');
    }

    /**
     * Monthly Attendance Recapitulation.
     */
    public function rekapIndex(Request $request)
    {
        $periode = $request->get('periode', Carbon::now()->format('Y-m'));
        $employees = Karyawan::where('role', 'karyawan')->get();
        $rekapData = [];

        foreach ($employees as $emp) {
            // Count total workdays recorded in this month
            $monthlyAttendances = Absensi::where('id_karyawan', $emp->id_karyawan)
                ->where('tanggal', 'like', $periode . '%')
                ->get();

            $presentCount = $monthlyAttendances->where('status_kehadiran', 'Hadir')->count();
            $sickCount = $monthlyAttendances->where('status_kehadiran', 'Sakit')->count();
            $leaveCount = $monthlyAttendances->where('status_kehadiran', 'Cuti')->count();
            $alpaCount = $monthlyAttendances->where('status_kehadiran', 'Alpa')->count();
            $lateMinutes = $monthlyAttendances->sum('menit_terlambat');

            // Approved Overtime Hours
            $approvedOvertimeHours = LemburCuti::where('id_karyawan', $emp->id_karyawan)
                ->where('jenis', 'Lembur')
                ->where('status_persetujuan', 'Disetujui')
                ->where('created_at', 'like', $periode . '%')
                ->sum('durasi');

            $rekapData[] = [
                'employee' => $emp,
                'hadir' => $presentCount,
                'sakit' => $sickCount,
                'cuti' => $leaveCount,
                'alpa' => $alpaCount,
                'terlambat' => $lateMinutes,
                'lembur' => $approvedOvertimeHours
            ];
        }

        return view('admin.rekap', compact('rekapData', 'periode'));
    }

    /**
     * Display payroll list & processors.
     */
    public function payrollIndex(Request $request)
    {
        $periode = $request->get('periode', Carbon::now()->format('Y-m'));
        
        $employees = Karyawan::where('role', 'karyawan')->get();
        
        $payrolls = Penggajian::with('karyawan')
            ->where('periode_bulan', $periode)
            ->get();

        return view('admin.payroll', compact('payrolls', 'employees', 'periode'));
    }

    /**
     * Process payroll automatically.
     */
    public function processPayroll(Request $request)
    {
        $request->validate([
            'periode' => ['required', 'string', 'max:7'],
        ]);

        $periode = $request->periode;
        $employees = Karyawan::where('role', 'karyawan')->get();
        $processedCount = 0;

        foreach ($employees as $emp) {
            // Check if already processed
            $existing = Penggajian::where('id_karyawan', $emp->id_karyawan)
                ->where('periode_bulan', $periode)
                ->first();

            if ($existing) {
                continue;
            }

            // 1. Calculate Overtime Pay: Rp 25.000 per hour
            $approvedOvertimeHours = LemburCuti::where('id_karyawan', $emp->id_karyawan)
                ->where('jenis', 'Lembur')
                ->where('status_persetujuan', 'Disetujui')
                ->where('created_at', 'like', $periode . '%')
                ->sum('durasi');
            
            $overtimePay = $approvedOvertimeHours * 25000;

            // 2. Calculate Late Deductions: Rp 1.000 per minute late
            $totalLateMinutes = Absensi::where('id_karyawan', $emp->id_karyawan)
                ->where('tanggal', 'like', $periode . '%')
                ->sum('menit_terlambat');
                
            $lateDeduction = $totalLateMinutes * 1000;

            // 3. BPJS Deduction: Flat Rp 150.000
            $bpjsDeduction = 150000;

            // Net Salary Formula
            $netSalary = ($emp->gaji_pokok + $emp->tunjangan + $overtimePay) - ($lateDeduction + $bpjsDeduction);

            // Ensure Net Salary doesn't go below 0
            if ($netSalary < 0) {
                $netSalary = 0;
            }

            Penggajian::create([
                'id_karyawan' => $emp->id_karyawan,
                'periode_bulan' => $periode,
                'total_lembur' => $overtimePay,
                'potongan_terlambat' => $lateDeduction,
                'potongan_bpjs' => $bpjsDeduction,
                'gaji_bersih' => $netSalary,
                'status_bayar' => 'Pending',
            ]);

            $processedCount++;
        }

        return redirect()->route('admin.payroll.index', ['periode' => $periode])
            ->with('success', 'Payroll berhasil dikalkulasi otomatis untuk ' . $processedCount . ' karyawan.');
    }

    /**
     * Publish payroll to employees (sets status to paid).
     */
    public function publishPayroll($id)
    {
        $payroll = Penggajian::findOrFail($id);
        $payroll->update(['status_bayar' => 'Dibayar']);

        return back()->with('success', 'Slip gaji periode ' . $payroll->periode_bulan . ' untuk ' . $payroll->karyawan->nama . ' berhasil dipublikasikan.');
    }

    /**
     * Publish all payroll for selected month.
     */
    public function publishAllPayroll(Request $request)
    {
        $request->validate(['periode' => ['required', 'string']]);
        
        $updated = Penggajian::where('periode_bulan', $request->periode)
            ->where('status_bayar', 'Pending')
            ->update(['status_bayar' => 'Dibayar']);

        return back()->with('success', 'Berhasil mempublikasikan ' . $updated . ' slip gaji untuk periode ' . $request->periode . '.');
    }

    /**
     * Financial reports page with Chart.js analytics.
     */
    public function laporanIndex(Request $request)
    {
        // Monthly summaries for the last 5 months
        $monthsData = [];
        $expensesData = [];
        
        for ($i = 4; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('Y-m');
            $label = Carbon::now()->subMonths($i)->translatedFormat('F Y');
            
            $totalExpense = Penggajian::where('periode_bulan', $month)
                ->where('status_bayar', 'Dibayar')
                ->sum('gaji_bersih');

            $monthsData[] = $label;
            $expensesData[] = $totalExpense;
        }

        // List of all monthly reports
        $monthlyReports = Penggajian::select('periode_bulan', 
                DB::raw('count(id_gaji) as total_slips'),
                DB::raw('sum(total_lembur) as total_lembur'),
                DB::raw('sum(potongan_terlambat + potongan_bpjs) as total_potongan'),
                DB::raw('sum(gaji_bersih) as total_bersih')
            )
            ->groupBy('periode_bulan')
            ->orderBy('periode_bulan', 'desc')
            ->get();

        return view('admin.laporan', compact('monthsData', 'expensesData', 'monthlyReports'));
    }
}
