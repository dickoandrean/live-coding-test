# Viera Mini ERP — Live Coding Assessment

Starter repository untuk live coding kandidat penerus **Viera ERP** (Laravel 10 · PHP 8.1+ · Filament 3.3 · Livewire 3 · SQLite · Spatie Permission + Filament Shield).

## Branch Soal

| Branch | Tiket Viera | Fokus Uji |
| :--- | :--- | :--- |
| `main` | — | Base Mini ERP (Multi-panel, Auth, Scoping Traits, Master Outlet & Mitra) |
| `case-a-pbn-report` | `TKT-2026-0174` | Laporan PBN Mingguan & Bulanan + Scoping Outlet + Export Excel |
| `case-c-harga-mitra` | `TKT-2026-0164` | Pengajuan Perubahan Harga Modal Mitra + Approval Workflow + Scoping Mitra |

## Cara Setup Cepat (Zero Setup DB — SQLite)

```bash
git checkout <nama-branch-soal>
composer install
cp .env.example .env
php artisan key:generate
# Buat file SQLite kosong (PowerShell: New-Item database/database.sqlite -Force | Bash: touch database/database.sqlite)
php artisan migrate:fresh --seed
php artisan serve
```

Lalu buka `http://127.0.0.1:8000` dan baca file **`SOAL.md`** di root repository.

## Panel Tersedia

* `/admin` — Admin & Filament Shield
* `/purchasing` — Operasional Purchasing & Laporan
* `/outlet` — Operasional Cabang / Outlet
* `/mitra` — Portal Mitra UMKM

## Akun Dummy (Password semua akun: `password`)

| Email | Role | Outlet / Mitra | Akses Panel |
| :--- | :--- | :--- | :--- |
| `superadmin@viera.test` | `super_admin` | Semua | Semua panel |
| `purchasing@viera.test` | `manager_purchasing` | Semua | `/purchasing`, `/outlet` |
| `manager@viera.test` | `manager_operasional` | Semua | `/purchasing`, `/outlet` |
| `toko.panam@viera.test` | `kepala_toko` | Viera Panam | `/outlet`, `/purchasing` |
| `toko.sudirman@viera.test` | `kepala_toko` | Viera Sudirman | `/outlet`, `/purchasing` |
| `toko.bandara@viera.test` | `kepala_toko` | Viera Bandara SSK II | `/outlet`, `/purchasing` |
| `toko.dumai@viera.test` | `kepala_toko` | Viera Dumai | `/outlet`, `/purchasing` |
| `mitra.bolu@viera.test` | `mitra` | UMKM Bolu Kemojo Mak Cik | `/mitra` |
| `mitra.keripik@viera.test` | `mitra` | Keripik Nanas Riau Jaya | `/mitra` |
| `mitra.kopi@viera.test` | `mitra` | Kopi Liberika Meranti | `/mitra` |
