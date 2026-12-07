# AGENTS.md — Konvensi Viera Mini ERP

Pedoman arsitektur mini yang meniru konvensi production **Viera-Filament ERP**:

1. **Multi-Panel**: Lokasi file menentukan panel tempat ia muncul (`app/Filament/Purchasing/`, `app/Filament/Outlet/`, `app/Filament/Mitra/`, `app/Filament/Resources/` untuk Admin). Jangan menaruh fitur bisnis di Admin.
2. **Isolasi Data (Scoping)**:
   - Model milik cabang wajib pakai trait `App\Traits\BelongsToOutlet`.
   - Model milik mitra wajib pakai trait `App\Traits\BelongsToMitra`.
   - **`DB::table()` melewati global scope Eloquent** — bila memakai query builder manual, wajib filter `outlet_id` / `mitra_id` secara eksplisit di backend, bukan hanya menyembunyikan filter di UI.
3. **Otorisasi (Filament Shield)**:
   - Custom Page wajib menggunakan `HasPageShield` / `canAccess()` yang mengecek permission (`super_admin` lolos).
   - Jangan hardcode `if ($user->id === 1)` atau memberi akses semua fitur ke role cabang/mitra.
4. **Status & Logika Bisnis**:
   - Gunakan **Backed Enum** di `app/Enums/` untuk status (implement `HasLabel` & `HasColor` bila dipakai di Filament). Jangan hardcode string status mentah di banyak tempat.
   - Pisahkan logika bisnis berat (kalkulasi laporan, approval, update harga + histori) ke `app/Services/` atau method Model — bukan ditumpuk di Filament Form/Action/Blade.
5. **Integritas Data**:
   - Operasi yang mengubah lebih dari 1 tabel (mis. approve pengajuan + update harga produk + catat histori) wajib dibungkus `DB::transaction()` dan aman dari double-submit (cek status di dalam transaksi).
