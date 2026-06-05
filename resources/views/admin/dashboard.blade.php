@extends('layouts.app')

@section('title', 'HRD Dashboard')
@section('header_title', 'Dashboard HRD & Admin')
@section('header_subtitle', 'Kelola data karyawan, verifikasi kehadiran, dan hitung payroll bulanan dengan mudah.')

@section('content')
<!-- Stat Cards -->
<div class="dashboard-grid fade-in">
    <div class="stat-card">
        <div class="stat-info">
            <h3>Total Karyawan</h3>
            <p>{{ $totalEmployees }} Orang</p>
        </div>
        <div class="stat-icon blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Hadir Hari Ini</h3>
            <p>{{ $presentToday }} Orang</p>
        </div>
        <div class="stat-icon green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Pengajuan Pending</h3>
            <p>{{ $pendingRequests }} Permohonan</p>
        </div>
        <div class="stat-icon red">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Payroll Bulan Ini</h3>
            <p>Rp {{ number_format($monthlyPayrollExpense, 0, ',', '.') }}</p>
        </div>
        <div class="stat-icon cyan">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
    </div>
</div>

<div class="content-columns fade-in">
    <!-- Left Column: Recent Requests -->
    <div class="card" style="overflow: hidden;">
        <div class="card-header">
            <h3>Pengajuan Terbaru</h3>
            <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-outline btn-sm">
                Lihat Semua
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Jenis</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRequests as $req)
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: white;">{{ $req->karyawan->nama }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $req->karyawan->jabatan }}</div>
                            </td>
                            <td>
                                <span style="font-weight: 500; color: {{ $req->jenis == 'Cuti' ? '#00f5d4' : '#4361ee' }}">
                                    {{ $req->jenis }}
                                </span>
                            </td>
                            <td>{{ $req->durasi }} {{ $req->jenis == 'Cuti' ? 'Hari' : 'Jam' }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($req->status_persetujuan) }}">
                                    {{ $req->status_persetujuan }}
                                </span>
                            </td>
                            <td>
                                @if($req->status_persetujuan === 'Pending')
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('admin.verifikasi.approve', $req->id_pengajuan) }}" class="btn btn-primary btn-sm" style="background-color: var(--success); padding: 4px 8px; font-size: 11px;">Setujui</a>
                                        <a href="{{ route('admin.verifikasi.reject', $req->id_pengajuan) }}" class="btn btn-danger btn-sm" style="padding: 4px 8px; font-size: 11px;">Tolak</a>
                                    </div>
                                @else
                                    <span style="color: var(--text-muted); font-size: 12px;">Selesai diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px 0;">
                                Tidak ada riwayat pengajuan terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Right Column: Settings Param Card -->
    <div class="card">
        <div class="card-header">
            <h3>Parameter Sistem</h3>
        </div>
        
        <ul style="list-style: none; display: flex; flex-direction: column; gap: 15px;">
            <li style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                <span style="color: var(--text-muted); font-size: 14px;">Batas Toleransi Masuk</span>
                <span style="font-weight: 600; color: white; background: var(--bg-input); padding: 4px 10px; border-radius: 6px; font-size: 13px;">08:00 WIB</span>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                <span style="color: var(--text-muted); font-size: 14px;">Tarif Lembur per Jam</span>
                <span style="font-weight: 600; color: var(--accent); background: var(--bg-input); padding: 4px 10px; border-radius: 6px; font-size: 13px;">Rp 25.000 / Jam</span>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                <span style="color: var(--text-muted); font-size: 14px;">Denda Keterlambatan</span>
                <span style="font-weight: 600; color: var(--danger); background: var(--bg-input); padding: 4px 10px; border-radius: 6px; font-size: 13px;">Rp 1.000 / Menit</span>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: var(--text-muted); font-size: 14px;">Potongan BPJS Tetap</span>
                <span style="font-weight: 600; color: white; background: var(--bg-input); padding: 4px 10px; border-radius: 6px; font-size: 13px;">Rp 150.000 / Bulan</span>
            </li>
        </ul>
        
        <div style="margin-top: 25px; background: rgba(67, 97, 238, 0.1); border: 1px dashed rgba(67, 97, 238, 0.3); border-radius: 12px; padding: 15px; font-size: 12px; color: var(--text-muted);">
            <p>💡 <b>Petunjuk Payroll:</b> Sistem otomatis akan merekap seluruh jam lembur disetujui dan menit keterlambatan pada akhir bulan untuk diformulasikan ke Slip Gaji bulanan karyawan.</p>
        </div>
    </div>
</div>
@endsection
