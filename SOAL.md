# Live Coding Assessment — Viera Mini ERP (Case A + Case C)

> **Format:** Hybrid (± 90–120 menit): **75–90 menit coding (boleh pakai AI)** untuk menyelesaikan **Case A & Case C** + **20–30 menit bedah kode & modifikasi kecil (tanpa AI)**.
> **Aturan:** Wajib **share screen penuh** selama sesi (termasuk prompt AI bila menggunakan AI). Baca `AGENTS.md` dan kode starter sebelum mulai mengoding.

---

## 1. Persiapan Environment & Inisialisasi Git (Wajib di Awal)

Ekstrak file `viera-live-coding-starter.zip`, masuk ke foldernya, lalu jalankan perintah berikut **sebelum mulai mengoding**:

```bash
cd viera-live-coding-starter
git init
git add .
git commit -m "chore: initial starter"

composer install
cp .env.example .env
php artisan key:generate
# Buat file SQLite kosong (PowerShell: New-Item database/database.sqlite -Force | Bash: touch database/database.sqlite)
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Semua akun dummy memakai password: `password`.
**Biasakan commit secara berkala** (minimal 1 commit untuk Case A dan 1 commit untuk Case C) agar riwayat pekerjaan Anda terlacak rapi.

---

## 2. Case A — Laporan PBN Mingguan & Bulanan (`TKT-2026-0174`)

> *"Request dari tim gudang barang nasional: di panel Purchasing tambahkan laporan Permintaan Barang Nasional (PBN) **mingguan dan bulanan** yang **sudah disetujui**, supaya tim bisa mengecek berapa banyak produk nasional yang terserap per outlet setiap minggu maupun setiap bulan."*

### Yang Sudah Tersedia
* Menu **Daftar PBN** di `/purchasing` (`PermintaanBarangNasionalResource`) berisi **66 data PBN** lintas 3 bulan (Oktober – Desember 2026) & 4 outlet (`Panam`, `Sudirman`, `Bandara SSK II`, `Dumai`).
* Permission Shield `page_LaporanPbnPage` sudah di-seed ke `manager_purchasing`, `manager_operasional`, dan `kepala_toko` (`super_admin` selalu lolos).

### Tugas Case A
Buat Custom Page `App\Filament\Purchasing\Pages\LaporanPbnPage` di panel `/purchasing`:
1. **Otorisasi (Shield):** Lindungi halaman dengan `HasPageShield` / `canAccess()` yang mengecek permission `page_LaporanPbnPage` (`super_admin` selalu lolos).
2. **Filter & Isolasi Outlet:**
   * Mode Periode (`Mingguan` / `Bulanan`), Rentang Tanggal (`Tanggal Mulai` – `Tanggal Akhir`), dan Filter Outlet.
   * Role manajerial (`$user->isManagerial()`) bisa pilih semua/1 outlet. Role `kepala_toko` **otomatis terkunci ke outlet miliknya di query backend** (`session('current_outlet_id')` / `$user->outlet_id`), bukan cuma disembunyikan di UI.
3. **Akurasi Agregasi:**
   * Hanya menghitung PBN berstatus **`approved`** (`PbnStatus::Approved`).
   * Gunakan **`qty_approved`** (bukan `qty_requested`, karena ada PBN yang disetujui sebagian).
   * Tampilkan **Summary Cards** (Total PBN Disetujui, Total Qty Disetujui, Total Nilai) & **Tabel Rekap** per periode (Mingguan / Bulanan).
4. **Arsitektur Bersih:** Pisahkan query/agregasi ke Service (`App\Services\LaporanPbnService`) dan hindari N+1.
5. **Bonus:** Export Excel (`maatwebsite/excel`) sesuai filter aktif.

---

## 3. Case C — Pengajuan Perubahan Harga Modal Mitra (`TKT-2026-0164`)

> *"Pengajuan perubahan harga modal mitra bisa dilakukan by sistem."*

### Yang Sudah Tersedia
* Panel `/mitra` sudah memiliki menu **Produk Saya** (`App\Filament\Mitra\Resources\MitraProductResource`) terisolasi via `BelongsToMitra`.
* Panel `/purchasing` sudah memiliki menu **Produk Mitra** (`App\Filament\Purchasing\Resources\MitraProductResource`) berisi 20 produk UMKM (4 mitra aktif + 1 non-aktif) beserta **10 riwayat harga awal** (`harga_modal_histories`).

### Tugas Case C
1. **Skema, Model & Enum:** Buat migration & model `PengajuanHargaModal` (memakai `BelongsToMitra`) + Backed Enum status (`Pending`, `Approved`, `Rejected`). Simpan `mitra_id`, `mitra_product_id`, `requested_by`, `harga_modal_lama`, `harga_modal_baru`, `alasan_pengajuan`, `status`, `reviewed_by`, `reviewed_at`, `catatan_reviewer`.
2. **Alur di Panel `/mitra` (Pengaju):**
   * Mitra melihat daftar pengajuan miliknya sendiri & membuat pengajuan baru untuk produk aktif miliknya sendiri.
   * **Anti-IDOR:** Tidak boleh bisa memilih/mengajukan produk mitra lain (aman di UI & backend). `mitra_id` & `harga_modal_lama` wajib ditetapkan di backend.
   * Validasi: `harga_modal_baru` positif, berbeda dari harga saat ini, dan tidak boleh ada 2 pengajuan `Pending` sekaligus untuk produk yang sama.
   * Mitra **tidak boleh** bisa Approve/Reject pengajuannya sendiri.
3. **Alur di Panel `/purchasing` (Reviewer):**
   * Purchasing/Super Admin melihat semua pengajuan (filter status & mitra).
   * **Approve** (hanya untuk `Pending`): bungkus dalam `DB::transaction()` + aman dari double-approve (`lockForUpdate()` / cek ulang status), ubah status ke `Approved`, update `mitra_products.harga_modal`, dan catat 1 baris baru di `harga_modal_histories`.
   * **Reject** (hanya untuk `Pending`): wajib isi `catatan_reviewer`, ubah status ke `Rejected` tanpa mengubah harga produk.
4. **Arsitektur Bersih:** Pisahkan logika Approve & Reject ke Service (`App\Services\PengajuanHargaModalService`).

---

## 4. Akun Dummy (Password semua akun: `password`)

| Email | Role | Scope | Panel |
| :--- | :--- | :--- | :--- |
| `purchasing@viera.test` | `manager_purchasing` | Semua Outlet & Mitra | `/purchasing` |
| `manager@viera.test` | `manager_operasional` | Semua Outlet | `/purchasing` |
| `toko.panam@viera.test` | `kepala_toko` | Hanya Viera Panam | `/purchasing` |
| `toko.sudirman@viera.test` | `kepala_toko` | Hanya Viera Sudirman | `/purchasing` |
| `mitra.bolu@viera.test` | `mitra` | UMKM Bolu Kemojo Mak Cik | `/mitra` |
| `mitra.keripik@viera.test` | `mitra` | Keripik Nanas Riau Jaya | `/mitra` |
| `mitra.kopi@viera.test` | `mitra` | Kopi Liberika Meranti | `/mitra` |
| `superadmin@viera.test` | `super_admin` | Semua | Semua panel |
