@extends('layouts.app')

@section('title', 'Manajemen Karyawan')
@section('header_title', 'Manajemen Karyawan')
@section('header_subtitle', 'Kelola informasi profil, jabatan, dan komponen gaji utama seluruh staf perusahaan.')

@section('content')
<div class="content-columns fade-in">
    <!-- Left Column: Form (Add / Edit) -->
    <div class="card" style="height: fit-content; position: sticky; top: 20px;">
        <div class="card-header">
            <h3 id="form-title">Tambah Karyawan Baru</h3>
            <button type="button" id="cancel-edit-btn" class="btn btn-outline btn-sm" style="display: none;" onclick="resetForm()">Batal Edit</button>
        </div>
        
        <form id="employee-form" action="{{ route('admin.karyawan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            
            <div class="form-group">
                <label for="nip" class="form-label">NIP (Nomor Induk Pegawai)</label>
                <input type="text" name="nip" id="nip" class="form-control" placeholder="Contoh: KAY003" value="{{ old('nip') }}" required>
                @error('nip')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" placeholder="Contoh: Andi Wijaya" value="{{ old('nama') }}" required>
                @error('nama')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input type="text" name="jabatan" id="jabatan" class="form-control" placeholder="Contoh: Staff Admin, Manager, dll." value="{{ old('jabatan') }}" required>
                @error('jabatan')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="gaji_pokok" class="form-label">Gaji Pokok (Rupiah)</label>
                <input type="number" name="gaji_pokok" id="gaji_pokok" class="form-control" placeholder="Contoh: 5000000" value="{{ old('gaji_pokok') }}" required>
                @error('gaji_pokok')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="tunjangan" class="form-label">Tunjangan Jabatan / Makan</label>
                <input type="number" name="tunjangan" id="tunjangan" class="form-control" placeholder="Contoh: 800000" value="{{ old('tunjangan') }}" required>
                @error('tunjangan')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Contoh: andi@penggajian.com" value="{{ old('email') }}" required>
                @error('email')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label" id="password-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                <small style="color: var(--text-muted); font-size: 11px; margin-top: 4px; display: block;" id="password-hint">Gunakan minimal 4 karakter sandi login.</small>
                @error('password')
                    <span style="color: var(--danger); font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary btn-block" id="submit-btn">Daftarkan Karyawan</button>
        </form>
    </div>
    
    <!-- Right Column: Employee Table -->
    <div class="card" style="overflow: hidden;">
        <div class="card-header">
            <h3>Daftar Karyawan Aktif</h3>
            <span>Total Karyawan: <b>{{ $employees->count() }} Orang</b></span>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>NIP & Profil</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: white;">{{ $emp->nama }}</div>
                                <div style="font-size: 11px; color: var(--accent); font-family: monospace;">{{ $emp->nip }}</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">{{ $emp->email }}</div>
                            </td>
                            <td>
                                <span style="font-weight: 500; color: #ffffff; background: var(--bg-input); padding: 4px 10px; border-radius: 6px; font-size: 13px;">
                                    {{ $emp->jabatan }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($emp->gaji_pokok, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($emp->tunjangan, 0, ',', '.') }}</td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <!-- Edit Button (triggers JS client-side edit mode) -->
                                    <button type="button" class="btn btn-outline btn-sm" onclick="editEmployee({{ json_encode($emp) }})">
                                        Edit
                                    </button>
                                    
                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.karyawan.destroy', $emp->id_karyawan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data karyawan {{ $emp->nama }}? Seluruh riwayat absensi dan penggajian juga akan dihapus!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="background-color: transparent; border: 1px solid var(--danger); color: var(--danger);">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                                Belum ada karyawan terdaftar dalam sistem.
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
    function editEmployee(employee) {
        // Change Form Action & Method to PUT
        const form = document.getElementById('employee-form');
        form.action = `/admin/karyawan/${employee.id_karyawan}`;
        document.getElementById('form-method').value = 'PUT';
        
        // Change Form Titles & Buttons
        document.getElementById('form-title').textContent = 'Edit Data Karyawan';
        document.getElementById('submit-btn').textContent = 'Perbarui Data Karyawan';
        document.getElementById('submit-btn').style.backgroundColor = 'var(--accent)';
        document.getElementById('submit-btn').style.color = '#0b0f19';
        document.getElementById('cancel-edit-btn').style.display = 'block';
        
        // Populate inputs
        document.getElementById('nip').value = employee.nip;
        document.getElementById('nip').disabled = true; // Block NIP changes
        document.getElementById('nama').value = employee.nama;
        document.getElementById('jabatan').value = employee.jabatan;
        document.getElementById('gaji_pokok').value = employee.gaji_pokok;
        document.getElementById('tunjangan').value = employee.tunjangan;
        document.getElementById('email').value = employee.email;
        
        // Modify password requirements for edits
        document.getElementById('password').required = false;
        document.getElementById('password-label').textContent = 'Password Baru (Opsional)';
        document.getElementById('password-hint').textContent = 'Biarkan kosong jika tidak ingin mengubah kata sandi.';
        
        // Scroll smoothly to form
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function resetForm() {
        const form = document.getElementById('employee-form');
        form.action = "{{ route('admin.karyawan.store') }}";
        document.getElementById('form-method').value = 'POST';
        
        // Reset Titles & Buttons
        document.getElementById('form-title').textContent = 'Tambah Karyawan Baru';
        document.getElementById('submit-btn').textContent = 'Daftarkan Karyawan';
        document.getElementById('submit-btn').style.backgroundColor = 'var(--primary)';
        document.getElementById('submit-btn').style.color = '#ffffff';
        document.getElementById('cancel-edit-btn').style.display = 'none';
        
        // Enable NIP input
        document.getElementById('nip').disabled = false;
        
        // Reset inputs
        form.reset();
        
        // Reset Password requirements
        document.getElementById('password').required = true;
        document.getElementById('password-label').textContent = 'Password';
        document.getElementById('password-hint').textContent = 'Gunakan minimal 4 karakter sandi login.';
    }
</script>
@endsection
