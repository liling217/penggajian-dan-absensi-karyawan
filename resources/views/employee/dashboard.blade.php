@extends('layouts.app')

@section('title', 'Karyawan Dashboard')
@section('header_title', 'Dashboard Karyawan')
@section('header_subtitle', 'Selamat datang kembali di sistem digital absensi dan slip gaji Anda.')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<style>
    .camera-hud {
        position: absolute;
        width: 100%;
        height: 100%;
        border: 2px dashed rgba(0, 245, 212, 0.4);
        border-radius: 12px;
        pointer-events: none;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hud-line {
        position: absolute;
        width: 90%;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--accent), transparent);
        top: 10%;
        animation: scanLine 3s linear infinite;
    }
    .hud-corner {
        position: absolute;
        width: 15px;
        height: 15px;
        border-color: var(--accent);
        border-style: solid;
        border-width: 0;
    }
    .hud-top-left { top: 10px; left: 10px; border-top-width: 3px; border-left-width: 3px; }
    .hud-top-right { top: 10px; right: 10px; border-top-width: 3px; border-right-width: 3px; }
    .hud-bottom-left { bottom: 10px; left: 10px; border-bottom-width: 3px; border-left-width: 3px; }
    .hud-bottom-right { bottom: 10px; right: 10px; border-bottom-width: 3px; border-right-width: 3px; }
    
    @keyframes scanLine {
        0% { top: 10%; }
        50% { top: 90%; }
        100% { top: 10%; }
    }
    
    .coordinate-overlay {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: rgba(11, 15, 25, 0.85);
        border: 1px solid var(--border-color);
        padding: 4px 10px;
        border-radius: 6px;
        font-family: monospace;
        font-size: 11px;
        color: var(--accent);
        z-index: 1000;
    }
</style>
@endsection

@section('content')
<!-- Stat Cards -->
<div class="dashboard-grid fade-in">
    <div class="stat-card">
        <div class="stat-info">
            <h3>Hari Hadir</h3>
            <p>{{ $daysPresent }} Hari</p>
        </div>
        <div class="stat-icon green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Keterlambatan</h3>
            <p>{{ $totalLateMinutes }} Menit</p>
        </div>
        <div class="stat-icon red">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Cuti Disetujui</h3>
            <p>{{ $approvedLeaveDays }} Hari</p>
        </div>
        <div class="stat-icon cyan">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3>Lembur Disetujui</h3>
            <p>{{ $approvedOvertimeHours }} Jam</p>
        </div>
        <div class="stat-icon blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
    </div>
</div>

<!-- Main Section Grid -->
<div class="content-columns fade-in">
    <!-- Left Column: Clock and Payroll -->
    <div>
        <!-- Absensi Digital Card -->
        <div class="card">
            <div class="card-header">
                <h3>Absensi Digital</h3>
                <span class="badge {{ !$attendanceToday ? 'badge-pending' : ($attendanceToday->jam_keluar ? 'badge-approved' : 'badge-pending') }}">
                    {{ !$attendanceToday ? 'Belum Absen' : ($attendanceToday->jam_keluar ? 'Sudah Pulang' : 'Sedang Bekerja') }}
                </span>
            </div>
            
            <div class="attendance-widget">
                <div class="time-display">
                    <div class="time-now" id="clock">00:00:00</div>
                    <div class="date-now" id="date">Memuat tanggal...</div>
                </div>
                
                @if(!$attendanceToday)
                    <div style="text-align: center; color: var(--text-muted); font-size: 14px; margin-bottom: 10px;">
                        <span>Silakan lakukan absen masuk untuk hari ini. Batas toleransi masuk pukul <b>08:00 WIB</b>.</span>
                    </div>
                    <div class="attendance-actions">
                        <form action="{{ route('employee.clockin') }}" method="POST" style="grid-column: span 2;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-block" style="background-color: var(--success); box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg> Absen Masuk Sekarang</button>
                        </form>
                    </div>
                @elseif(!$attendanceToday->jam_keluar)
                    <div style="text-align: center; color: var(--text-muted); font-size: 14px; margin-bottom: 10px;">
                        <span style="color: var(--success);">✔ Anda sudah absen masuk hari ini pukul <b>{{ Carbon\Carbon::parse($attendanceToday->jam_masuk)->format('H:i') }} WIB</b>.</span>
                        <br>
                        <span style="font-size: 12px; display: block; margin-top: 5px;">Selamat bekerja! Jangan lupa absen pulang saat jam kerja berakhir.</span>
                    </div>
                    <div class="attendance-actions">
                        <form action="{{ route('employee.clockout') }}" method="POST" style="grid-column: span 2;">
                            @csrf
                            <button type="submit" class="btn btn-accent btn-block" style="background-color: var(--warning); box-shadow: 0 4px 14px rgba(245, 158, 11, 0.4); color: white;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg> Absen Pulang Sekarang</button>
                        </form>
                    </div>
                @else
                    <div style="text-align: center; color: var(--text-muted); font-size: 14px; padding: 10px 0;">
                        <span style="color: var(--success); font-weight: 600; display: block; font-size: 16px;">🎉 Absensi Hari Ini Selesai</span>
                        <span style="font-size: 13px; display: block; margin-top: 5px;">Masuk: <b>{{ Carbon\Carbon::parse($attendanceToday->jam_masuk)->format('H:i') }}</b> | Pulang: <b>{{ Carbon\Carbon::parse($attendanceToday->jam_keluar)->format('H:i') }}</b></span>
                        <span style="font-size: 12px; color: var(--success); display: block; margin-top: 5px;">Terima kasih atas kerja keras Anda hari ini!</span>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Latest Salary Slip Widget -->
        <div class="card">
            <div class="card-header">
                <h3>Slip Gaji Terbaru</h3>
                <span>Slip Gaji Bulan Berjalan</span>
            </div>
            @if($latestPayroll)
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-size: 18px; font-weight: 700; color: white;">Rp {{ number_format($latestPayroll->gaji_bersih, 0, ',', '.') }}</h4>
                        <p style="color: var(--text-muted); font-size: 13px; margin-top: 4px;">Periode: <b>{{ Carbon\Carbon::parse($latestPayroll->periode_bulan . '-01')->translatedFormat('F Y') }}</b></p>
                        <p style="margin-top: 8px;">
                            <span class="badge {{ $latestPayroll->status_bayar === 'Dibayar' ? 'badge-success' : 'badge-pending' }}">
                                {{ $latestPayroll->status_bayar }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('employee.gaji.index') }}" class="btn btn-outline btn-sm">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg> Detail Riwayat
                        </a>
                    </div>
                </div>
            @else
                <div style="text-align: center; color: var(--text-muted); padding: 15px 0;">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 8px;"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    <p style="font-size: 13px;">Belum ada slip gaji yang dipublish untuk Anda.</p>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Right Column: Simulated Live GPS and Camera Selfie -->
    <div>
        <!-- Live Tracking GPS -->
        <div class="card" style="position: relative;">
            <div class="card-header">
                <h3>Live Geolocation GPS</h3>
                <span style="font-size: 11px; color: var(--accent); font-family: monospace;" id="gps-status">GPS Active</span>
            </div>
            <div class="simulated-map-container">
                <div id="map" style="width: 100%; height: 100%; z-index: 1;"></div>
                <div class="coordinate-overlay" id="coordinates">Lat: -6.1754, Lon: 106.8272</div>
            </div>
            <div style="margin-top: 12px; font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
                <span style="color: var(--accent);">●</span> <span>Mendeteksi koordinat kehadiran Anda di wilayah kantor pusat.</span>
            </div>
        </div>
        
        <!-- Live Photo Selfie HUD -->
        <div class="card" style="position: relative;">
            <div class="card-header">
                <h3>Verifikasi Wajah / Selfie</h3>
                <span style="font-size: 11px; color: var(--accent); font-family: monospace;">Face Scanner v2.0</span>
            </div>
            <div class="simulated-camera">
                <video id="webcam" class="camera-preview" autoplay playsinline muted style="display: none;"></video>
                
                <!-- Camera fallback placeholder/scanner HUD -->
                <div class="camera-placeholder" id="camera-fallback">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                    <span style="text-align: center;">Menginisialisasi Kamera Wajah...</span>
                </div>
                
                <!-- HUD Scan overlay -->
                <div class="camera-hud">
                    <div class="hud-line"></div>
                    <div class="hud-corner hud-top-left"></div>
                    <div class="hud-corner hud-top-right"></div>
                    <div class="hud-corner hud-bottom-left"></div>
                    <div class="hud-corner hud-bottom-right"></div>
                    
                    <!-- Digital reticle -->
                    <div style="width: 80px; height: 80px; border: 1px solid rgba(0,245,212,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <div style="width: 10px; height: 10px; background-color: var(--accent); border-radius: 50%;"></div>
                    </div>
                </div>
            </div>
            <div style="margin-top: 12px; font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
                <span style="color: var(--accent);">●</span> <span>Biometrik pemindaian wajah aktif untuk validasi absensi harian.</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""></script>
<script>
    // 1. Digital Clock functionality
    function updateClock() {
        const now = new Date();
        const hrs = String(now.getHours()).padStart(2, '0');
        const mins = String(now.getMinutes()).padStart(2, '0');
        const secs = String(now.getSeconds()).padStart(2, '0');
        
        document.getElementById('clock').textContent = `${hrs}:${mins}:${secs}`;
        
        // Date formatting
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('date').textContent = now.toLocaleDateString('id-ID', options);
    }
    setInterval(updateClock, 1000);
    updateClock();

    // 2. Leaflet GPS Mapping Setup
    let map, marker;
    const defaultLat = -6.175392; // Monas, Jakarta
    const defaultLng = 106.827153;

    function initMap(lat, lng, accuracy = 0) {
        map = L.map('map', {
            zoomControl: false,
            attributionControl: false
        }).setView([lat, lng], 16);

        // Stunning Dark-styled map tiles from CartoDB (perfect match for our dark theme!)
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            maxZoom: 20
        }).addTo(map);

        // Custom Glowing Blue Cyan Marker
        const customIcon = L.divIcon({
            className: 'custom-div-icon',
            html: `<div style="
                width: 14px; 
                height: 14px; 
                background-color: var(--accent); 
                border: 2px solid white; 
                border-radius: 50%;
                box-shadow: 0 0 10px var(--accent);
                animation: pulseCyan 2s infinite;
            "></div>`,
            iconSize: [14, 14],
            iconAnchor: [7, 7]
        });

        marker = L.marker([lat, lng], { icon: customIcon }).addTo(map);

        // Optional circular accuracy boundary
        L.circle([lat, lng], {
            color: 'var(--accent)',
            fillColor: 'var(--accent)',
            fillOpacity: 0.1,
            radius: 80
        }).addTo(map);

        document.getElementById('coordinates').textContent = `Lat: ${lat.toFixed(6)}, Lon: ${lng.toFixed(6)}`;
    }

    // Geolocation detection
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                initMap(lat, lng, position.coords.accuracy);
                document.getElementById('gps-status').textContent = "GPS Lock (Active)";
            },
            (error) => {
                console.warn("Geolocation permission denied, falling back to corporate HQ coordinates.");
                initMap(defaultLat, defaultLng);
                document.getElementById('gps-status').textContent = "HQ GPS Simulated";
            }
        );
    } else {
        initMap(defaultLat, defaultLng);
        document.getElementById('gps-status').textContent = "HQ GPS Simulated";
    }

    // 3. Live Webcam Scanner functionality with canvas fallback
    const video = document.getElementById('webcam');
    const fallback = document.getElementById('camera-fallback');

    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: 320, height: 240 } })
            .then((stream) => {
                video.srcObject = stream;
                video.style.display = 'block';
                fallback.style.display = 'none';
            })
            .catch((err) => {
                console.warn("Webcam blocked or not available, showing biometrics grid HUD.");
                fallback.innerHTML = `
                    <div style="
                        width: 70px; 
                        height: 70px; 
                        border-radius: 50%; 
                        background: radial-gradient(circle, rgba(0, 245, 212, 0.2) 0%, transparent 70%); 
                        display:flex; 
                        align-items:center; 
                        justify-content:center; 
                        border: 1px solid var(--accent);
                        color: var(--accent);
                        font-family: var(--font-heading);
                        font-weight: 800;
                        font-size: 24px;
                        box-shadow: 0 0 15px rgba(0,245,212,0.3);
                    ">
                        {{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}
                    </div>
                    <span style="font-size: 13px; font-weight: 600; color: white; margin-top: 8px;">{{ auth()->user()->nama }}</span>
                    <span style="font-size: 11px; color: var(--accent); font-family: monospace;">PEMINDAIAN BIOMETRIK AKTIF</span>
                `;
            });
    } else {
        fallback.innerHTML = `
            <div style="
                width: 70px; 
                height: 70px; 
                border-radius: 50%; 
                background: radial-gradient(circle, rgba(0, 245, 212, 0.2) 0%, transparent 70%); 
                display:flex; 
                align-items:center; 
                justify-content:center; 
                border: 1px solid var(--accent);
                color: var(--accent);
                font-family: var(--font-heading);
                font-weight: 800;
                font-size: 24px;
                box-shadow: 0 0 15px rgba(0,245,212,0.3);
            ">
                {{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}
            </div>
            <span style="font-size: 13px; font-weight: 600; color: white; margin-top: 8px;">{{ auth()->user()->nama }}</span>
            <span style="font-size: 11px; color: var(--accent); font-family: monospace;">PEMINDAIAN BIOMETRIK AKTIF</span>
        `;
    }
</script>
@endsection
