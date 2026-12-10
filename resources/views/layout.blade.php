<!-- Layout SIAKAD UIN STS Jambi - Bootstrap Biru -->
<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD - UIN Sultan Thaha Saifuddin Jambi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-size: 14px; color: #1e293b; }
        .topbar { background: #1e3a8a; color: white; padding: 10px 0; }
        .sidebar { background: white; min-height: 100vh; border-right: 1px solid #e2e8f0; }
        .sidebar a { display: block; padding: 12px 20px; color: #334155; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #eff6ff; color: #1e3a8a; font-weight: 600; border-left: 4px solid #1e3a8a; }
        .sidebar .label { font-size: 11px; color: #94a3b8; padding: 15px 20px 5px; font-weight: 700; text-transform: uppercase; }
        .card-box { background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; }
        .table thead th { background: #1e3a8a; color: white; font-size: 13px; }
        .btn-primary { background: #1e3a8a; border-color: #1e3a8a; }
        .form-label { font-weight: 600; }
    </style>
</head>
<body>
<div class="topbar">
    <div class="container-fluid px-4 d-flex justify-content-between">
        <div><strong>SIAKAD UIN SULTAN THAHA SAIFUDDIN JAMBI</strong><br><small>Sistem Informasi Akademik</small></div>
        <div class="text-end"><small>Admin Akademik</small><br><strong>UIN STS Jambi</strong></div>
    </div>
</div>
<div class="container-fluid"><div class="row">
    <div class="col-md-2 sidebar p-0">
        <div class="label">Menu Utama</div>
        <a href="{{ route('nilai.index') }}">Dashboard</a>
        <div class="label">Master Data</div>
        <a href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a>
        <a href="{{ route('matkul.index') }}">Data Mata Kuliah</a>
        <div class="label">Nilai</div>
        <a href="{{ route('nilai.index') }}">Rekap Nilai</a>
        <a href="{{ route('nilai.create') }}">Input Nilai</a>
    </div>
    <div class="col-md-10 p-4">
        <div class="card-box">@yield('content')</div>
        <p class="text-center text-muted mt-3" style="font-size:12px;">© 2026 UIN Sultan Thaha Saifuddin Jambi</p>
    </div>
</div></div>
</body>
</html>