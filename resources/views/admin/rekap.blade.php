@extends('layouts.app')

@section('title', 'Rekapitulasi Absensi')
@section('header_title', 'Rekapitulasi Absensi Bulanan')
@section('header_subtitle', 'Penilaian otomatis kehadiran harian, keterlambatan kumulatif, dan jam lembur staf per bulan.')

@section('content')
<!-- Filter Month Bar -->
<div class="card fade-in no-print">
    <form action="{{ route('admin.rekap.index') }}" method="GET" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px;">
            <label for="periode" class="form-label">Pilih Periode Bulan</label>
            <input type="month" name="periode" id="periode" class="form-control" value="{{ $periode }}" required>
        </div>
        <div>
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg> Cari Data
            </button>
        </div>
    </form>
</div>

<!-- Rekapitulasi Table -->
<div class="card fade-in" style="overflow: hidden;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Data Kehadiran - Periode {{ Carbon\Carbon::parse($periode . '-01')->translatedFormat('F Y') }}</h3>
        
        <!-- Print Action -->
        <button onclick="window.print()" class="btn btn-outline btn-sm no-print">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 2 9 2 20 6 20"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg> Cetak Rekap Bulanan
        </button>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>NIP & Nama Karyawan</th>
                    <th>Jabatan</th>
                    <th style="text-align: center; color: var(--success);">Hadir (H)</th>
                    <th style="text-align: center; color: var(--warning);">Sakit (S)</th>
                    <th style="text-align: center; color: var(--accent);">Cuti (C)</th>
                    <th style="text-align: center; color: var(--danger);">Alpa (A)</th>
                    <th style="text-align: center; color: #4361ee;">Lembur (Jam)</th>
                    <th style="text-align: center; color: #f87171;">Terlambat (Menit)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapData as $data)
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: white;">{{ $data['employee']->nama }}</div>
                            <div style="font-size: 11px; color: var(--text-muted); font-family: monospace;">{{ $data['employee']->nip }}</div>
                        </td>
                        <td>
                            <span style="font-size: 13px; color: var(--text-muted);">
                                {{ $data['employee']->jabatan }}
                            </span>
                        </td>
                        <td style="text-align: center; font-weight: 600; color: var(--success);">
                            {{ $data['hadir'] }} Hari
                        </td>
                        <td style="text-align: center;">
                            {{ $data['sakit'] }} Hari
                        </td>
                        <td style="text-align: center; font-weight: 500; color: var(--accent);">
                            {{ $data['cuti'] }} Hari
                        </td>
                        <td style="text-align: center; font-weight: 600; color: {{ $data['alpa'] > 0 ? 'var(--danger)' : 'var(--text-muted)' }}">
                            {{ $data['alpa'] }} Hari
                        </td>
                        <td style="text-align: center; font-weight: 600; color: #4361ee;">
                            {{ $data['lembur'] }} Jam
                        </td>
                        <td style="text-align: center; font-weight: 600; color: {{ $data['terlambat'] > 0 ? '#f87171' : 'var(--text-muted)' }}">
                            {{ $data['terlambat'] }} Menit
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                            Tidak ada data absensi untuk periode bulan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
