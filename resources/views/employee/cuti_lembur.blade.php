@extends('layouts.app')

@section('title', 'Pengajuan Cuti & Lembur')
@section('header_title', 'Pengajuan Cuti & Lembur')
@section('header_subtitle', 'Ajukan dispensasi cuti atau klaim waktu lembur Anda beserta bukti pendukung.')

@section('content')
<div class="content-columns fade-in">
    <!-- Left Column: Application Form -->
    <div class="card">
        <div class="card-header">
            <h3>Form Pengajuan Baru</h3>
        </div>
        
        <form action="{{ route('employee.cutilembur.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="jenis" class="form-label">Jenis Pengajuan</label>
                <select name="jenis" id="jenis" class="form-control" onchange="adjustForm()" required>
                    <option value="Cuti" {{ old('jenis') == 'Cuti' ? 'selected' : '' }}>Cuti / Sakit / Izin Kerja</option>
                    <option value="Lembur" {{ old('jenis') == 'Lembur' ? 'selected' : '' }}>Lembur Kerja</option>
                </select>
                @error('jenis')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="durasi" class="form-label" id="durasi-label">Durasi (Hari)</label>
                <input type="number" name="durasi" id="durasi" class="form-control" min="1" placeholder="Contoh: 2" value="{{ old('durasi') }}" required>
                <small style="color: var(--text-muted); font-size: 11px; margin-top: 4px; display: block;" id="durasi-hint">Masukkan jumlah hari kerja yang diajukan.</small>
                @error('durasi')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="bukti" class="form-label">Dokumen Bukti (Optional)</label>
                <input type="file" name="bukti" id="bukti" class="form-control" style="padding: 8px;">
                <small style="color: var(--text-muted); font-size: 11px; margin-top: 4px; display: block;">Unggah bukti surat dokter, surat tugas, dll. (Max: 2MB, PDF/JPG/PNG)</small>
                @error('bukti')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="keterangan" class="form-label">Alasan / Keterangan</label>
                <textarea name="keterangan" id="keterangan" class="form-control" rows="4" placeholder="Tuliskan alasan detail pengajuan Anda di sini..." required>{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Kirim Pengajuan</button>
        </form>
    </div>
    
    <!-- Right Column: History List -->
    <div class="card" style="overflow: hidden;">
        <div class="card-header">
            <h3>Riwayat Pengajuan</h3>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tgl Diajukan</th>
                        <th>Jenis</th>
                        <th>Durasi</th>
                        <th>Keterangan</th>
                        <th>Bukti</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                        <tr>
                            <td>{{ $req->created_at->format('d/m/Y') }}</td>
                            <td>
                                <span style="font-weight: 600; color: {{ $req->jenis == 'Cuti' ? '#00f5d4' : '#4361ee' }}">
                                    {{ $req->jenis }}
                                </span>
                            </td>
                            <td>{{ $req->durasi }} {{ $req->jenis == 'Cuti' ? 'Hari' : 'Jam' }}</td>
                            <td style="max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $req->keterangan }}">
                                {{ $req->keterangan }}
                            </td>
                            <td>
                                @if($req->bukti)
                                    <a href="{{ asset($req->bukti) }}" target="_blank" class="btn btn-outline btn-sm" style="padding: 4px 8px; font-size: 11px;">
                                        Lihat File
                                    </a>
                                @else
                                    <span style="color: var(--text-muted); font-size: 12px;">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ strtolower($req->status_persetujuan) }}">
                                    {{ $req->status_persetujuan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 30px 0;">
                                Belum ada riwayat pengajuan cuti atau lembur.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function adjustForm() {
        const jenisSelect = document.getElementById('jenis');
        const durasiLabel = document.getElementById('durasi-label');
        const durasiHint = document.getElementById('durasi-hint');
        const durasiInput = document.getElementById('durasi');
        
        if (jenisSelect.value === 'Lembur') {
            durasiLabel.textContent = 'Durasi (Jam)';
            durasiHint.textContent = 'Masukkan perkiraan jumlah jam lembur kerja.';
            durasiInput.placeholder = 'Contoh: 3';
        } else {
            durasiLabel.textContent = 'Durasi (Hari)';
            durasiHint.textContent = 'Masukkan jumlah hari kerja yang diajukan.';
            durasiInput.placeholder = 'Contoh: 2';
        }
    }
    
    // Run on load
    adjustForm();
</script>
@endsection
