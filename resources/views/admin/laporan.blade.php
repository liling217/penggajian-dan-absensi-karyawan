@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('header_title', 'Laporan Keuangan & Analisis')
@section('header_subtitle', 'Analisis pengeluaran bulanan upah karyawan, grafik kas keluar, dan rekapitulasi audit payroll.')

@section('content')
<div class="dashboard-grid fade-in no-print">
    <!-- Stat Card 1 -->
    <div class="stat-card" style="grid-column: span 2;">
        <div class="stat-info">
            <h3>Total Pengeluaran Kas (Histori Gaji Dibayar)</h3>
            <p>Rp {{ number_format(collect($expensesData)->sum(), 0, ',', '.') }}</p>
        </div>
        <div class="stat-icon green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
    </div>
    
    <!-- Stat Card 2 -->
    <div class="stat-card">
        <div class="stat-info">
            <h3>Disbursement Aktif</h3>
            <p>{{ $monthlyReports->count() }} Periode</p>
        </div>
        <div class="stat-icon blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
        </div>
    </div>
</div>

<div class="content-columns fade-in" style="margin-bottom: 40px;">
    <!-- Chart Column (Hidden on Print) -->
    <div class="card no-print">
        <div class="card-header">
            <h3>Tren Pengeluaran Gaji (5 Bulan Terakhir)</h3>
        </div>
        <div class="chart-container">
            <canvas id="expenseChart"></canvas>
        </div>
    </div>
    
    <!-- Quick Analytics Info -->
    <div class="card">
        <div class="card-header">
            <h3>Ringkasan Audit Gaji</h3>
        </div>
        
        <ul style="list-style: none; display: flex; flex-direction: column; gap: 15px;">
            <li style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                <span style="color: var(--text-muted); font-size: 14px;">Total Komponen Lembur</span>
                <span style="font-weight: 600; color: var(--accent);">Rp {{ number_format($monthlyReports->sum('total_lembur'), 0, ',', '.') }}</span>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                <span style="color: var(--text-muted); font-size: 14px;">Denda & Potongan BPJS</span>
                <span style="font-weight: 600; color: var(--danger);">- Rp {{ number_format($monthlyReports->sum('total_potongan'), 0, ',', '.') }}</span>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center;">
                <span style="color: var(--text-muted); font-size: 14px;">Total Kas Bersih Keluar</span>
                <span style="font-weight: 700; color: var(--success);">Rp {{ number_format($monthlyReports->sum('total_bersih'), 0, ',', '.') }}</span>
            </li>
        </ul>
        
        <div style="margin-top: 25px; background: rgba(16, 185, 129, 0.1); border: 1px dashed rgba(16, 185, 129, 0.3); border-radius: 12px; padding: 15px; font-size: 12px; color: var(--text-muted);">
            <p>💡 <b>Status Laporan:</b> Rekapitulasi dihitung berdasarkan seluruh slip gaji yang diterbitkan dan dipublikasikan dengan status <b>Dibayar</b>.</p>
        </div>
    </div>
</div>

<!-- Monthly Expenditure Table -->
<div class="card fade-in" style="overflow: hidden;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Laporan Rincian Kas Penggajian Bulanan</h3>
        
        <!-- Print Laporan Button -->
        <button onclick="window.print()" class="btn btn-outline btn-sm no-print">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 2 9 2 20 6 20"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg> Cetak Laporan Keuangan
        </button>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Periode Bulan</th>
                    <th style="text-align: center;">Karyawan Terbayar</th>
                    <th>Subtotal Uang Lembur</th>
                    <th>Subtotal Potongan</th>
                    <th>Total Gaji Bersih Terbit</th>
                    <th style="text-align: center;">Status Audit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($monthlyReports as $rep)
                    @php
                        $periodeDate = Carbon\Carbon::parse($rep->periode_bulan . '-01');
                    @endphp
                    <tr>
                        <td style="font-weight: 700; color: white;">
                            {{ $periodeDate->translatedFormat('F Y') }}
                        </td>
                        <td style="text-align: center; font-weight: 600;">
                            {{ $rep->total_slips }} Slip Gaji
                        </td>
                        <td style="color: var(--accent);">+ Rp {{ number_format($rep->total_lembur, 0, ',', '.') }}</td>
                        <td style="color: var(--danger);">- Rp {{ number_format($rep->total_potongan, 0, ',', '.') }}</td>
                        <td style="font-weight: 800; color: var(--success); font-size: 15px;">
                            Rp {{ number_format($rep->total_bersih, 0, ',', '.') }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-success">Fully Paid</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                            Belum ada laporan pengeluaran penggajian terbit.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Chart.js initialization (only if element exists)
    const ctx = document.getElementById('expenseChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthsData) !!},
                datasets: [{
                    label: 'Kas Keluar Penggajian (Rupiah)',
                    data: {!! json_encode($expensesData) !!},
                    backgroundColor: 'rgba(67, 97, 238, 0.65)',
                    borderColor: '#4361ee',
                    borderWidth: 2,
                    borderRadius: 8,
                    hoverBackgroundColor: 'rgba(0, 245, 212, 0.8)',
                    hoverBorderColor: '#00f5d4'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#1a2336'
                        },
                        ticks: {
                            color: '#9ca3af',
                            callback: function(value, index, values) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#9ca3af'
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
