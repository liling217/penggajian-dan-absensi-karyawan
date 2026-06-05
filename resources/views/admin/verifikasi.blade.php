@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan')
@section('header_title', 'Verifikasi Cuti & Lembur')
@section('header_subtitle', 'Tinjau permohonan lembur dan dispensasi cuti staf sebelum direkapitulasi ke dalam payroll.')

@section('content')
<div class="card fade-in" style="overflow: hidden;">
    <div class="card-header">
        <h3>Daftar Permohonan Cuti & Lembur</h3>
        <span>Total pengajuan terdaftar: <b>{{ $requests->count() }}</b></span>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Karyawan</th>
                    <th>Jenis</th>
                    <th>Durasi</th>
                    <th>Alasan / Keterangan</th>
                    <th>Dokumen Bukti</th>
                    <th>Status Persetujuan</th>
                    <th style="text-align: center;">Aksi Pengelola</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: white;">{{ $req->karyawan->nama }}</div>
                            <div style="font-size: 11px; color: var(--accent); font-family: monospace;">{{ $req->karyawan->nip }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $req->karyawan->jabatan }}</div>
                        </td>
                        <td>
                            <span style="font-weight: 600; color: {{ $req->jenis == 'Cuti' ? '#00f5d4' : '#4361ee' }}">
                                {{ $req->jenis }}
                            </span>
                        </td>
                        <td>
                            <span style="font-weight: 500;">
                                {{ $req->durasi }} {{ $req->jenis == 'Cuti' ? 'Hari Kerja' : 'Jam Lembur' }}
                            </span>
                        </td>
                        <td style="max-width: 250px; line-height: 1.4; font-size: 13px;" title="{{ $req->keterangan }}">
                            {{ $req->keterangan }}
                        </td>
                        <td>
                            @if($req->bukti)
                                <a href="{{ asset($req->bukti) }}" target="_blank" class="btn btn-outline btn-sm" style="padding: 4px 10px; font-size: 11px;">
                                    View Bukti File
                                </a>
                            @else
                                <span style="color: var(--text-muted); font-size: 12px;">Tanpa Bukti</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ strtolower($req->status_persetujuan) }}">
                                {{ $req->status_persetujuan }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            @if($req->status_persetujuan === 'Pending')
                                <div style="display: inline-flex; gap: 8px; justify-content: center;">
                                    <form action="{{ route('admin.verifikasi.approve', $req->id_pengajuan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI pengajuan {{ $req->jenis }} oleh {{ $req->karyawan->nama }}?')">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm" style="background-color: var(--success); box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);">
                                            ✔ Setujui
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.verifikasi.reject', $req->id_pengajuan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK pengajuan {{ $req->jenis }} oleh {{ $req->karyawan->nama }}?')">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" style="background-color: transparent; border: 1px solid var(--danger); color: var(--danger);">
                                            ❌ Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div style="color: var(--text-muted); font-size: 12px; font-style: italic;">
                                    Sudah Diproses oleh HRD
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                            Belum ada pengajuan permohonan Cuti atau Lembur masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
