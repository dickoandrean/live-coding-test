<?php

namespace Database\Seeders;

use App\Enums\PbnStatus;
use App\Models\Outlet;
use App\Models\PermintaanBarangNasional;
use App\Models\PermintaanBarangNasionalItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class CaseAPbnSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Seed Shield permissions untuk halaman laporan PBN
        $permissions = [
            'page_LaporanPbnPage',
            'view_any_permintaan::barang::nasional',
            'view_permintaan::barang::nasional',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        foreach (['manager_purchasing', 'manager_operasional', 'kepala_toko'] as $roleName) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo($permissions);
            }
        }

        // 12 Produk Nasional (fokus utama PBN)
        $produkNasionalData = [
            ['sku' => 'NAS-001', 'name' => 'Indomie Goreng Special (Karton 40 pcs)', 'unit' => 'karton', 'harga_modal' => 112000, 'harga_jual' => 128000],
            ['sku' => 'NAS-002', 'name' => 'Kopi Kapal Api Special 165g (Pack 10)', 'unit' => 'pack', 'harga_modal' => 145000, 'harga_jual' => 165000],
            ['sku' => 'NAS-003', 'name' => 'Teh Botol Sosro Kotak 250ml (Karton 24)', 'unit' => 'karton', 'harga_modal' => 86000, 'harga_jual' => 102000],
            ['sku' => 'NAS-004', 'name' => 'SilverQueen Chunky Bar Cashew 95g (Box 12)', 'unit' => 'box', 'harga_modal' => 248000, 'harga_jual' => 295000],
            ['sku' => 'NAS-005', 'name' => 'Beng-Beng Wafer Chocolate (Box 20)', 'unit' => 'box', 'harga_modal' => 42000, 'harga_jual' => 52000],
            ['sku' => 'NAS-006', 'name' => 'Chitato Sapi Panggang 68g (Karton 12)', 'unit' => 'karton', 'harga_modal' => 118000, 'harga_jual' => 142000],
            ['sku' => 'NAS-007', 'name' => 'Oreo Vanilla Cream 123g (Pack 12)', 'unit' => 'pack', 'harga_modal' => 98000, 'harga_jual' => 118000],
            ['sku' => 'NAS-008', 'name' => 'Ultra Milk Full Cream 1000ml (Karton 12)', 'unit' => 'karton', 'harga_modal' => 210000, 'harga_jual' => 246000],
            ['sku' => 'NAS-009', 'name' => 'Kacang Garuda Panggang 180g (Pack 10)', 'unit' => 'pack', 'harga_modal' => 168000, 'harga_jual' => 195000],
            ['sku' => 'NAS-010', 'name' => 'Milo Active-Go 3in1 Bag 790g (Pack 6)', 'unit' => 'pack', 'harga_modal' => 390000, 'harga_jual' => 445000],
            ['sku' => 'NAS-011', 'name' => 'Khong Guan Red Assorted Kaleng 1600g', 'unit' => 'kaleng', 'harga_modal' => 96000, 'harga_jual' => 115000],
            ['sku' => 'NAS-012', 'name' => 'Yupi Strawberry Kiss Gummy (Box 24)', 'unit' => 'box', 'harga_modal' => 54000, 'harga_jual' => 68000],
        ];

        $nasionalProducts = [];
        foreach ($produkNasionalData as $item) {
            $nasionalProducts[] = Product::updateOrCreate(
                ['sku' => $item['sku']],
                array_merge($item, ['category' => 'produk_nasional', 'is_active' => true])
            );
        }

        // 3 Produk Non-Nasional (konteks katalog Viera & Mitra — bukan barang nasional)
        $nonNasionalData = [
            ['sku' => 'VRA-001', 'name' => 'Ketan Talam Durian Viera Original', 'category' => 'produk_viera', 'unit' => 'box', 'harga_modal' => 32000, 'harga_jual' => 52000],
            ['sku' => 'VRA-002', 'name' => 'Bolu Kemojo Pandan Viera', 'category' => 'produk_viera', 'unit' => 'box', 'harga_modal' => 18000, 'harga_jual' => 28000],
            ['sku' => 'MTR-P01', 'name' => 'Keripik Nanas Riau Jaya 200g', 'category' => 'produk_mitra', 'unit' => 'pack', 'harga_modal' => 16000, 'harga_jual' => 25000],
        ];

        foreach ($nonNasionalData as $item) {
            Product::updateOrCreate(['sku' => $item['sku']], array_merge($item, ['is_active' => true]));
        }

        $outlets = Outlet::orderBy('id')->get();
        $approver = User::where('email', 'purchasing@viera.test')->first() ?? User::first();
        $requestersByOutlet = User::whereNotNull('outlet_id')->get()->keyBy('outlet_id');

        // Deterministic seed supaya hasil rekap konsisten saat dicek pewawancara
        mt_srand(20261207);

        // Rentang data: 1 Okt 2026 s/d 6 Des 2026 (10 minggu, 3 bulan berbeda)
        $startDate = Carbon::create(2026, 10, 1);
        $endDate = Carbon::create(2026, 12, 6);

        $statusPool = [
            PbnStatus::Approved, PbnStatus::Approved, PbnStatus::Approved,
            PbnStatus::Approved, PbnStatus::Approved, PbnStatus::Approved,
            PbnStatus::Approved, PbnStatus::Pending, PbnStatus::Pending,
            PbnStatus::Draft, PbnStatus::Rejected, PbnStatus::Cancelled,
        ];

        $catatanByStatus = [
            'approved' => [
                'Stok mingguan reguler cabang',
                'Restock jelang akhir pekan & rombongan bus',
                'Permintaan rutin produk fast-moving',
                'Penambahan stok promo bulanan',
                'Sebagian qty disesuaikan dengan stok gudang nasional',
            ],
            'pending' => ['Menunggu verifikasi stok gudang nasional'],
            'draft' => ['Masih dicek ulang oleh kepala toko'],
            'rejected' => ['Stok gudang kosong / dialihkan ke periode berikutnya'],
            'cancelled' => ['Dibatalkan cabang karena revisi jadwal kirim'],
        ];

        $sequence = 1;
        $cursor = $startDate->copy();

        while ($cursor->lte($endDate)) {
            foreach ($outlets as $outletIndex => $outlet) {
                // Frekuensi realistis per cabang:
                // Panam & Sudirman: 2x seminggu (Senin & Kamis)
                // Bandara: 2x seminggu (Selasa & Jumat — lonjakan weekend)
                // Dumai: 1x seminggu (Rabu)
                $dayOfWeek = $cursor->dayOfWeek; // 0=Sun .. 6=Sat
                $shouldCreate = match ($outletIndex) {
                    0, 1 => in_array($dayOfWeek, [Carbon::MONDAY, Carbon::THURSDAY], true),
                    2 => in_array($dayOfWeek, [Carbon::TUESDAY, Carbon::FRIDAY], true),
                    default => $dayOfWeek === Carbon::WEDNESDAY,
                };

                if (! $shouldCreate) {
                    continue;
                }

                $status = $statusPool[mt_rand(0, count($statusPool) - 1)];
                $requester = $requestersByOutlet->get($outlet->id) ?? $approver;
                $nomorPbn = sprintf('PBN-%s-%03d', $cursor->format('Ym'), $sequence++);
                $notesList = $catatanByStatus[$status->value];

                $pbn = PermintaanBarangNasional::create([
                    'nomor_pbn' => $nomorPbn,
                    'outlet_id' => $outlet->id,
                    'requested_by' => $requester->id,
                    'approved_by' => $status === PbnStatus::Approved ? $approver->id : null,
                    'tanggal_permintaan' => $cursor->toDateString(),
                    'approved_at' => $status === PbnStatus::Approved
                        ? $cursor->copy()->addHours(mt_rand(2, 18))
                        : null,
                    'status' => $status,
                    'catatan' => $notesList[mt_rand(0, count($notesList) - 1)],
                ]);

                // 3 sampai 6 item produk nasional per PBN
                $itemCount = mt_rand(3, 6);
                $pickedKeys = array_rand($nasionalProducts, $itemCount);
                if (! is_array($pickedKeys)) {
                    $pickedKeys = [$pickedKeys];
                }

                // Multiplier volume per outlet (Panam & Bandara paling ramai)
                $volumeMultiplier = match ($outletIndex) {
                    0 => 1.4,
                    1 => 1.2,
                    2 => 1.5,
                    default => 0.8,
                };

                foreach ($pickedKeys as $key) {
                    $product = $nasionalProducts[$key];
                    $qtyRequested = max(2, (int) round(mt_rand(4, 22) * $volumeMultiplier));

                    // Edge case penting: ~25% item yang approved mendapat partial approval (qty_approved < qty_requested)
                    $qtyApproved = null;
                    if ($status === PbnStatus::Approved) {
                        $isPartial = mt_rand(1, 4) === 1;
                        $qtyApproved = $isPartial
                            ? max(1, $qtyRequested - mt_rand(1, max(1, (int) floor($qtyRequested * 0.3))))
                            : $qtyRequested;
                    }

                    $effectiveQty = $qtyApproved ?? $qtyRequested;
                    $hargaSatuan = (float) $product->harga_modal;

                    PermintaanBarangNasionalItem::create([
                        'permintaan_barang_nasional_id' => $pbn->id,
                        'product_id' => $product->id,
                        'qty_requested' => $qtyRequested,
                        'qty_approved' => $qtyApproved,
                        'harga_satuan' => $hargaSatuan,
                        'subtotal' => $effectiveQty * $hargaSatuan,
                    ]);
                }
            }

            $cursor->addDay();
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
