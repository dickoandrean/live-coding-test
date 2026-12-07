<?php

namespace Database\Seeders;

use App\Models\HargaModalHistory;
use App\Models\Mitra;
use App\Models\MitraProduct;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class CaseCHargaMitraSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $mitras = Mitra::all()->keyBy('code');
        $approver = User::where('email', 'purchasing@viera.test')->first() ?? User::first();

        $catalog = [
            'MTR-001' => [
                ['sku' => 'BLKM-001', 'name' => 'Bolu Kemojo Pandan Original', 'unit' => 'box', 'harga_modal' => 18000, 'harga_jual' => 28000, 'is_active' => true],
                ['sku' => 'BLKM-002', 'name' => 'Bolu Kemojo Durian Spesial', 'unit' => 'box', 'harga_modal' => 23000, 'harga_jual' => 35000, 'is_active' => true],
                ['sku' => 'BLKM-003', 'name' => 'Bolu Kemojo Keju Parut', 'unit' => 'box', 'harga_modal' => 21000, 'harga_jual' => 32000, 'is_active' => true],
                ['sku' => 'BLKM-004', 'name' => 'Bolu Kemojo Cokelat Lumer', 'unit' => 'box', 'harga_modal' => 20000, 'harga_jual' => 30000, 'is_active' => true],
                ['sku' => 'BLKM-005', 'name' => 'Mini Kemojo Assorted (Isi 6)', 'unit' => 'box', 'harga_modal' => 26000, 'harga_jual' => 39000, 'is_active' => true],
            ],
            'MTR-002' => [
                ['sku' => 'KRPN-001', 'name' => 'Keripik Nanas Original 200g', 'unit' => 'pack', 'harga_modal' => 16000, 'harga_jual' => 25000, 'is_active' => true],
                ['sku' => 'KRPN-002', 'name' => 'Keripik Nanas Pedas Manis 200g', 'unit' => 'pack', 'harga_modal' => 17000, 'harga_jual' => 26000, 'is_active' => true],
                ['sku' => 'KRPN-003', 'name' => 'Keripik Nanas Balado 150g', 'unit' => 'pack', 'harga_modal' => 14500, 'harga_jual' => 22000, 'is_active' => true],
                ['sku' => 'KRPN-004', 'name' => 'Stik Nanas Renyah 250g', 'unit' => 'pack', 'harga_modal' => 19000, 'harga_jual' => 29000, 'is_active' => true],
                ['sku' => 'KRPN-005', 'name' => 'Keripik Pisang Kepok Madu 200g', 'unit' => 'pack', 'harga_modal' => 15500, 'harga_jual' => 24000, 'is_active' => true],
            ],
            'MTR-003' => [
                ['sku' => 'KOPI-001', 'name' => 'Kopi Liberika Meranti Bubuk 250g', 'unit' => 'pack', 'harga_modal' => 38000, 'harga_jual' => 58000, 'is_active' => true],
                ['sku' => 'KOPI-002', 'name' => 'Kopi Liberika Roasted Bean 500g', 'unit' => 'pack', 'harga_modal' => 72000, 'harga_jual' => 105000, 'is_active' => true],
                ['sku' => 'KOPI-003', 'name' => 'Kopi Liberika Drip Bag (Isi 10)', 'unit' => 'box', 'harga_modal' => 45000, 'harga_jual' => 68000, 'is_active' => true],
                ['sku' => 'KOPI-004', 'name' => 'Kopi Liberika Honey Process 250g', 'unit' => 'pack', 'harga_modal' => 48000, 'harga_jual' => 72000, 'is_active' => true],
            ],
            'MTR-004' => [
                ['sku' => 'LMPK-001', 'name' => 'Lempuk Durian Bengkalis Original 250g', 'unit' => 'pcs', 'harga_modal' => 34000, 'harga_jual' => 52000, 'is_active' => true],
                ['sku' => 'LMPK-002', 'name' => 'Lempuk Durian Premium 500g', 'unit' => 'pcs', 'harga_modal' => 65000, 'harga_jual' => 98000, 'is_active' => true],
                ['sku' => 'LMPK-003', 'name' => 'Lempuk Durian Kemasan Ekonomis 150g', 'unit' => 'pcs', 'harga_modal' => 22000, 'harga_jual' => 34000, 'is_active' => true],
                ['sku' => 'LMPK-004', 'name' => 'Dodol Durian Pandan 250g', 'unit' => 'pcs', 'harga_modal' => 28000, 'harga_jual' => 42000, 'is_active' => true],
            ],
            // Mitra non-aktif (edge case)
            'MTR-005' => [
                ['sku' => 'SAGU-001', 'name' => 'Kerupuk Sagu Original (Discontinued)', 'unit' => 'pack', 'harga_modal' => 12000, 'harga_jual' => 18000, 'is_active' => false],
                ['sku' => 'SAGU-002', 'name' => 'Kerupuk Sagu Pedas (Discontinued)', 'unit' => 'pack', 'harga_modal' => 13000, 'harga_jual' => 19000, 'is_active' => false],
            ],
        ];

        $productsBySku = [];
        foreach ($catalog as $mitraCode => $items) {
            $mitra = $mitras->get($mitraCode);
            if (! $mitra) {
                continue;
            }

            foreach ($items as $item) {
                $productsBySku[$item['sku']] = MitraProduct::withoutGlobalScopes()->updateOrCreate(
                    ['sku' => $item['sku']],
                    array_merge($item, ['mitra_id' => $mitra->id])
                );
            }
        }

        // Riwayat perubahan harga modal sebelumnya (Jan – Okt 2026)
        $histories = [
            ['sku' => 'BLKM-001', 'lama' => 16500, 'baru' => 18000, 'tgl' => '2026-04-12 10:15:00', 'catatan' => 'Penyesuaian harga tepung terigu & telur Q2 2026'],
            ['sku' => 'BLKM-002', 'lama' => 21000, 'baru' => 23000, 'tgl' => '2026-06-05 14:20:00', 'catatan' => 'Kenaikan harga daging durian lokal'],
            ['sku' => 'BLKM-005', 'lama' => 24000, 'baru' => 26000, 'tgl' => '2026-08-18 09:30:00', 'catatan' => 'Upgrade kemasan dus laminasi'],
            ['sku' => 'KRPN-001', 'lama' => 14500, 'baru' => 16000, 'tgl' => '2026-05-03 11:00:00', 'catatan' => 'Kenaikan harga minyak goreng & nanas Kampar'],
            ['sku' => 'KRPN-002', 'lama' => 15500, 'baru' => 17000, 'tgl' => '2026-05-03 11:05:00', 'catatan' => 'Penyesuaian bahan baku bumbu pedas manis'],
            ['sku' => 'KRPN-004', 'lama' => 17500, 'baru' => 19000, 'tgl' => '2026-09-10 16:40:00', 'catatan' => 'Penyesuaian berat bersih dari 220g ke 250g'],
            ['sku' => 'KOPI-001', 'lama' => 35000, 'baru' => 38000, 'tgl' => '2026-07-01 10:00:00', 'catatan' => 'Kenaikan harga green bean Liberika panen 2026'],
            ['sku' => 'KOPI-002', 'lama' => 68000, 'baru' => 72000, 'tgl' => '2026-07-01 10:05:00', 'catatan' => 'Kenaikan harga green bean Liberika panen 2026'],
            ['sku' => 'LMPK-001', 'lama' => 31000, 'baru' => 34000, 'tgl' => '2026-08-22 13:15:00', 'catatan' => 'Musim durian berakhir, pasokan terbatas'],
            ['sku' => 'LMPK-002', 'lama' => 60000, 'baru' => 65000, 'tgl' => '2026-08-22 13:20:00', 'catatan' => 'Musim durian berakhir, pasokan terbatas'],
        ];

        foreach ($histories as $h) {
            $product = $productsBySku[$h['sku']] ?? null;
            if (! $product) {
                continue;
            }

            HargaModalHistory::create([
                'mitra_product_id' => $product->id,
                'harga_modal_lama' => $h['lama'],
                'harga_modal_baru' => $h['baru'],
                'changed_by' => $approver?->id,
                'catatan' => $h['catatan'],
                'changed_at' => Carbon::parse($h['tgl']),
            ]);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
