@extends('layouts.app')

@section('title', 'Riwayat Gaji & Slip')
@section('header_title', 'Riwayat Slip Gaji')
@section('header_subtitle', 'Pantau detail penerimaan upah bulanan Anda beserta riwayat pembayarannya.')

@section('content')
<div class="card fade-in" style="overflow: hidden;">
    <div class="card-header">
        <h3>Riwayat Transaksi Penggajian</h3>
        <span>Total slip terbit: <b>{{ $payrolls->count() }}</b></span>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Uang Lembur</th>
                    <th>Total Potongan</th>
                    <th>Gaji Bersih</th>
                    <th>Status</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $pay)
                    @php
                        $totalPotongan = $pay->potongan_terlambat + $pay->potongan_bpjs;
                        $periodeDate = Carbon\Carbon::parse($pay->periode_bulan . '-01');
                    @endphp
                    <tr>
                        <td style="font-weight: 600;">{{ $periodeDate->translatedFormat('F Y') }}</td>
                        <td>Rp {{ number_format($pay->karyawan->gaji_pokok, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($pay->karyawan->tunjangan, 0, ',', '.') }}</td>
                        <td style="color: var(--accent);">+ Rp {{ number_format($pay->total_lembur, 0, ',', '.') }}</td>
                        <td style="color: var(--danger);">- Rp {{ number_format($totalPotongan, 0, ',', '.') }}</td>
                        <td style="font-weight: 700; color: var(--success);">
                            Rp {{ number_format($pay->gaji_bersih, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $pay->status_bayar === 'Dibayar' ? 'success' : 'pending' }}">
                                {{ $pay->status_bayar }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            @if($pay->status_bayar === 'Dibayar')
                                <a href="{{ route('employee.gaji.slip', $pay->id_gaji) }}" target="_blank" class="btn btn-primary btn-sm" style="padding: 6px 14px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9V2h12v7"></path><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg> Cetak / PDF
                                </a>
                            @else
                                <button class="btn btn-outline btn-sm" style="cursor: not-allowed;" disabled>
                                    Menunggu Rilis
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 10px; opacity: 0.5;"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                            <p>Belum ada riwayat gaji yang dipublish untuk Anda.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
