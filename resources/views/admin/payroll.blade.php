@extends('layouts.app')

@section('title', 'Proses Payroll')
@section('header_title', 'Pemrosesan Payroll & Gaji')
@section('header_subtitle', 'Kalkulasi tunjangan, denda keterlambatan, uang lembur, dan BPJS karyawan secara otomatis.')

@section('content')
<!-- Filter Period Bar & Engine Controls -->
<div class="card fade-in no-print" style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 20px;">
    <!-- Filter -->
    <form action="{{ route('admin.payroll.index') }}" method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex: 1; min-width: 250px;">
        <div style="flex: 1;">
            <label for="periode" class="form-label">Pilih Periode Gaji</label>
            <input type="month" name="periode" id="periode" class="form-control" value="{{ $periode }}" required>
        </div>
        <div>
            <button type="submit" class="btn btn-outline" style="padding: 12px 24px;">
                Cari Periode
            </button>
        </div>
    </form>
    
    <!-- Action Panel -->
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <!-- Process Salary Engine -->
        <form action="{{ route('admin.payroll.process') }}" method="POST">
            @csrf
            <input type="hidden" name="periode" value="{{ $periode }}">
            <button type="submit" class="btn btn-primary" style="background-color: var(--primary); box-shadow: 0 4px 14px rgba(67, 97, 238, 0.4);">
                ⚡ Proses Gaji Otomatis
            </button>
        </form>
        
        <!-- Publish All Salaries -->
        @if($payrolls->where('status_bayar', 'Pending')->count() > 0)
            <form action="{{ route('admin.payroll.publish_all') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mempublikasikan seluruh slip gaji periode {{ $periode }} ini ke akun masing-masing karyawan?')">
                @csrf
                <input type="hidden" name="periode" value="{{ $periode }}">
                <button type="submit" class="btn btn-accent" style="color: #0b0f19; background-color: var(--accent); box-shadow: 0 4px 14px rgba(0, 245, 212, 0.4);">
                    📢 Publish Semua Gaji
                </button>
            </form>
        @endif
    </div>
</div>

<!-- Payroll Table View -->
<div class="card fade-in" style="overflow: hidden;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Rincian Payroll Karyawan - Periode {{ Carbon\Carbon::parse($periode . '-01')->translatedFormat('F Y') }}</h3>
        <span style="font-size: 13px; color: var(--text-muted);">
            Proses Terkalkulasi: <b>{{ $payrolls->count() }} dari {{ $employees->count() }} Karyawan</b>
        </span>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Informasi Staf</th>
                    <th>Gaji Pokok & Tunjangan</th>
                    <th style="color: var(--accent);">Tambahan Lembur</th>
                    <th style="color: #f87171;">Potongan Telat</th>
                    <th style="color: var(--danger);">Potongan BPJS</th>
                    <th style="font-weight: 700; color: var(--success);">Gaji Bersih</th>
                    <th>Status</th>
                    <th style="text-align: center;">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $pay)
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: white;">{{ $pay->karyawan->nama }}</div>
                            <div style="font-size: 11px; color: var(--accent); font-family: monospace;">{{ $pay->karyawan->nip }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $pay->karyawan->jabatan }}</div>
                        </td>
                        <td>
                            <div style="font-size: 13px;">GP: Rp {{ number_format($pay->karyawan->gaji_pokok, 0, ',', '.') }}</div>
                            <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">Tunj: Rp {{ number_format($pay->karyawan->tunjangan, 0, ',', '.') }}</div>
                        </td>
                        <td style="color: var(--accent); font-weight: 500;">
                            + Rp {{ number_format($pay->total_lembur, 0, ',', '.') }}
                        </td>
                        <td style="color: #f87171; font-weight: 500;">
                            - Rp {{ number_format($pay->potongan_terlambat, 0, ',', '.') }}
                        </td>
                        <td style="color: var(--danger); font-weight: 500;">
                            - Rp {{ number_format($pay->potongan_bpjs, 0, ',', '.') }}
                        </td>
                        <td style="font-weight: 700; color: var(--success); font-size: 15px;">
                            Rp {{ number_format($pay->gaji_bersih, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $pay->status_bayar === 'Dibayar' ? 'success' : 'pending' }}">
                                {{ $pay->status_bayar }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            @if($pay->status_bayar === 'Pending')
                                <form action="{{ route('admin.payroll.publish', $pay->id_gaji) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mempublikasikan slip gaji {{ $pay->karyawan->nama }} ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-accent btn-sm" style="color: #0b0f19; background-color: var(--accent); font-size: 11px; padding: 4px 10px;">
                                        Publish Gaji
                                    </button>
                                </form>
                            @else
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
                                    <span style="color: var(--success); font-size: 12px; font-weight: 600;">✔ Terkirim</span>
                                    <!-- Print preview link -->
                                    <a href="{{ route('employee.gaji.slip', $pay->id_gaji) }}" target="_blank" style="font-size: 11px; color: var(--text-muted); text-decoration: underline;">
                                        Lihat Slip
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 50px 0;">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 10px; opacity: 0.5;"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                            <p style="font-size: 14px;">Belum ada rincian payroll terkalkulasi untuk periode ini.</p>
                            <p style="font-size: 11px; color: #4b5563; margin-top: 4px;">Klik tombol <b>⚡ Proses Gaji Otomatis</b> di atas untuk menarik data absensi dan mengkalkulasinya.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
