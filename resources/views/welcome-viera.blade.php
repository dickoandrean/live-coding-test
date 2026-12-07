<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viera Mini ERP — Live Coding</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #0f172a; color: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 14px; padding: 2rem; max-width: 560px; width: 92%; box-shadow: 0 20px 40px rgba(0,0,0,.35); }
        h1 { margin: 0 0 .5rem; font-size: 1.5rem; }
        p { color: #94a3b8; margin: 0 0 1.5rem; line-height: 1.5; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
        a { display: block; padding: .9rem 1rem; border-radius: 10px; text-decoration: none; font-weight: 600; color: #fff; background: #334155; border: 1px solid #475569; transition: transform .15s, background .15s; }
        a:hover { background: #475569; transform: translateY(-1px); }
        a span { display: block; font-size: .78rem; font-weight: 400; color: #cbd5e1; margin-top: .2rem; }
        .note { margin-top: 1.5rem; font-size: .82rem; color: #94a3b8; border-top: 1px solid #334155; padding-top: 1rem; }
        code { background: #0f172a; padding: .15rem .4rem; border-radius: 4px; color: #fbbf24; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Viera Mini ERP — Live Coding</h1>
        <p>Pilih panel Filament yang sesuai dengan instruksi di file <code>SOAL.md</code> pada branch aktif Anda.</p>
        <div class="grid">
            <a href="/purchasing">Panel Purchasing<span>/purchasing</span></a>
            <a href="/outlet">Panel Outlet<span>/outlet</span></a>
            <a href="/mitra">Panel Mitra<span>/mitra</span></a>
            <a href="/admin">Panel Admin<span>/admin (Shield)</span></a>
        </div>
        <div class="note">
            Password semua akun dummy: <code>password</code>. Daftar akun lengkap tersedia di <code>README.md</code> dan <code>SOAL.md</code>.
        </div>
    </div>
</body>
</html>
