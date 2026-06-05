<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $gaji->karyawan->nama }} - {{ $gaji->periode_bulan }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            background-color: #0b0f19;
            color: #f3f4f6;
            padding: 40px 20px;
        }
        .slip-outer-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .print-slip-box {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }
        .slip-header-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-info h2 {
            font-size: 20px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff 30%, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .company-info p {
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 4px;
        }
        .slip-title {
            text-align: right;
        }
        .slip-title h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--accent);
            text-transform: uppercase;
        }
        .slip-title p {
            color: var(--text-muted);
            font-size: 13px;
            margin-top: 4px;
        }
        .slip-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 35px;
        }
        .slip-details-column table {
            width: 100%;
        }
        .slip-details-column td {
            padding: 6px 0;
            font-size: 14px;
        }
        .slip-details-column td.label {
            color: var(--text-muted);
            width: 120px;
        }
        .slip-details-column td.value {
            color: #ffffff;
            font-weight: 500;
        }
        .finance-breakdown-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        .finance-card {
            background-color: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
        }
        .finance-card h3 {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border-color);
        }
        .finance-card.pendapatan h3 { color: var(--accent); }
        .finance-card.potongan h3 { color: var(--danger); }
        
        .finance-table {
            width: 100%;
            border-collapse: collapse;
        }
        .finance-table td {
            padding: 8px 0;
            font-size: 14px;
        }
        .finance-table td.amount {
            text-align: right;
            font-weight: 500;
        }
        .finance-table tr.total-row td {
            border-top: 1px dashed var(--border-color);
            font-weight: 600;
            padding-top: 12px;
            color: #ffffff;
        }
        .net-salary-banner {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.2), rgba(0, 245, 212, 0.1));
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        .net-salary-banner h3 {
            font-size: 15px;
            color: var(--text-muted);
        }
        .net-salary-banner p {
            font-size: 26px;
            font-weight: 800;
            color: var(--accent);
            font-family: var(--font-heading);
        }
        .signatures-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            text-align: center;
            margin-top: 50px;
        }
        .signature-box h5 {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 70px;
        }
        .signature-box p {
            font-weight: 600;
            font-size: 14px;
            color: #ffffff;
        }
        .signature-box span {
            font-size: 12px;
            color: var(--text-muted);
        }
        
        /* Print & Action Controls styling */
        .controls-panel {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="slip-outer-container fade-in">
        
        <!-- Controls (Hidden on Print) -->
        <div class="controls-panel no-print">
            <button onclick="window.history.back()" class="btn btn-outline">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg> Kembali
            </button>
            <button onclick="window.print()" class="btn btn-primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 2 9 2 20 6 20"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg> Cetak / Simpan PDF
            </button>
        </div>

        <!-- Printable Slip Box -->
        <div class="print-slip-box">
            <!-- Header -->
            <div class="slip-header-grid">
                <div class="company-info">
                    <h2>PT. INOVASI TEKNOLOGI MANDIRI</h2>
                    <p>Gedung Technopreneur Lt. 4, Jl. Sudirman Kav. 21, Jakarta</p>
                    <p>Telp: (021) 555-8980 | Email: corporate@inovasitek.com</p>
                </div>
                <div class="slip-title">
                    <h1>SLIP GAJI</h1>
                    <p>Periode: <b>{{ Carbon\Carbon::parse($gaji->periode_bulan . '-01')->translatedFormat('F Y') }}</b></p>
                </div>
            </div>

            <!-- Details -->
            <div class="slip-details-grid">
                <div class="slip-details-column">
                    <table>
                        <tr>
                            <td class="label">NIP</td>
                            <td class="value">: &nbsp;{{ $gaji->karyawan->nip }}</td>
                        </tr>
                        <tr>
                            <td class="label">Nama Lengkap</td>
                            <td class="value">: &nbsp;{{ $gaji->karyawan->nama }}</td>
                        </tr>
                    </table>
                </div>
                <div class="slip-details-column">
                    <table>
                        <tr>
                            <td class="label">Jabatan</td>
                            <td class="value">: &nbsp;{{ $gaji->karyawan->jabatan }}</td>
                        </tr>
                        <tr>
                            <td class="label">Status Gaji</td>
                            <td class="value">: &nbsp;<span style="color: var(--success); font-weight: 600;">Lunas ({{ $gaji->status_bayar }})</span></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Financial Breakdown -->
            <div class="finance-breakdown-grid">
                <!-- Pendapatan Card -->
                <div class="finance-card pendapatan">
                    <h3>1. Komponen Pendapatan</h3>
                    <table class="finance-table">
                        <tr>
                            <td>Gaji Pokok</td>
                            <td class="amount">Rp {{ number_format($gaji->karyawan->gaji_pokok, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Tunjangan Jabatan / Makan</td>
                            <td class="amount">Rp {{ number_format($gaji->karyawan->tunjangan, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Uang Lembur (Jam Lembur)</td>
                            <td class="amount">Rp {{ number_format($gaji->total_lembur, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="total-row">
                            <td>Total Pendapatan (A)</td>
                            <td class="amount">Rp {{ number_format($gaji->karyawan->gaji_pokok + $gaji->karyawan->tunjangan + $gaji->total_lembur, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>

                <!-- Potongan Card -->
                <div class="finance-card potongan">
                    <h3>2. Komponen Potongan</h3>
                    <table class="finance-table">
                        <tr>
                            <td>Potongan Denda Terlambat</td>
                            <td class="amount">Rp {{ number_format($gaji->potongan_terlambat, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Potongan BPJS Ketenagakerjaan</td>
                            <td class="amount">Rp {{ number_format($gaji->potongan_bpjs, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="total-row">
                            <td>Total Potongan (B)</td>
                            <td class="amount">Rp {{ number_format($gaji->potongan_terlambat + $gaji->potongan_bpjs, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Net Salary Banner -->
            <div class="net-salary-banner">
                <div>
                    <h3>TAKE HOME PAY (GAJI BERSIH)</h3>
                    <p style="font-size: 11px; color: var(--text-muted); margin-top: 3px; font-weight: normal;">Formula: Total Pendapatan (A) - Total Potongan (B)</p>
                </div>
                <div>
                    <p>Rp {{ number_format($gaji->gaji_bersih, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Signatures -->
            <div class="signatures-grid">
                <div class="signature-box">
                    <h5>Penerima upah,</h5>
                    <p>{{ $gaji->karyawan->nama }}</p>
                    <span>Staf Karyawan</span>
                </div>
                <div class="signature-box">
                    <h5>Hormat Kami, HRD Departemen</h5>
                    <p>Dewi Lestari</p>
                    <span>HR Manager</span>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
