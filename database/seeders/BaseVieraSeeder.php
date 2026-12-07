<?php

namespace Database\Seeders;

use App\Models\Mitra;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class BaseVieraSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'super_admin',
            'direktur',
            'manager_purchasing',
            'manager_operasional',
            'manager_accounting',
            'audit',
            'kepala_toko',
            'mitra',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // Outlets (cabang Viera Oleh-Oleh)
        $panam = Outlet::updateOrCreate(
            ['code' => 'OUT-PKU-01'],
            [
                'name' => 'Viera Oleh-Oleh Panam',
                'city' => 'Pekanbaru',
                'address' => 'Jl. HR. Soebrantas KM 11, Panam, Pekanbaru',
                'is_active' => true,
            ]
        );

        $sudirman = Outlet::updateOrCreate(
            ['code' => 'OUT-PKU-02'],
            [
                'name' => 'Viera Oleh-Oleh Sudirman',
                'city' => 'Pekanbaru',
                'address' => 'Jl. Jend. Sudirman No. 214, Pekanbaru',
                'is_active' => true,
            ]
        );

        $bandara = Outlet::updateOrCreate(
            ['code' => 'OUT-PKU-03'],
            [
                'name' => 'Viera Oleh-Oleh Bandara SSK II',
                'city' => 'Pekanbaru',
                'address' => 'Terminal Keberangkatan Bandara SSK II, Pekanbaru',
                'is_active' => true,
            ]
        );

        $dumai = Outlet::updateOrCreate(
            ['code' => 'OUT-DMI-01'],
            [
                'name' => 'Viera Oleh-Oleh Dumai',
                'city' => 'Dumai',
                'address' => 'Jl. Sukajadi No. 88, Dumai',
                'is_active' => true,
            ]
        );

        // Mitras (UMKM / Supplier Oleh-Oleh)
        $mitraBolu = Mitra::updateOrCreate(
            ['code' => 'MTR-001'],
            [
                'name' => 'UMKM Bolu Kemojo Mak Cik',
                'contact_person' => 'Siti Aminah',
                'phone' => '0812-7500-1101',
                'city' => 'Pekanbaru',
                'is_active' => true,
            ]
        );

        $mitraKeripik = Mitra::updateOrCreate(
            ['code' => 'MTR-002'],
            [
                'name' => 'Keripik Nanas Riau Jaya',
                'contact_person' => 'Hendra Wijaya',
                'phone' => '0812-7500-2202',
                'city' => 'Kampar',
                'is_active' => true,
            ]
        );

        $mitraKopi = Mitra::updateOrCreate(
            ['code' => 'MTR-003'],
            [
                'name' => 'Kopi Liberika Meranti',
                'contact_person' => 'Budi Santoso',
                'phone' => '0812-7500-3303',
                'city' => 'Kepulauan Meranti',
                'is_active' => true,
            ]
        );

        Mitra::updateOrCreate(
            ['code' => 'MTR-004'],
            [
                'name' => 'Lempuk Durian Bengkalis Asli',
                'contact_person' => 'Rahmawati',
                'phone' => '0812-7500-4404',
                'city' => 'Bengkalis',
                'is_active' => true,
            ]
        );

        // Inactive mitra for edge-case testing
        Mitra::updateOrCreate(
            ['code' => 'MTR-005'],
            [
                'name' => 'Kerupuk Sagu Lama (Non-Aktif)',
                'contact_person' => 'Zulkifli',
                'phone' => '0812-7500-5505',
                'city' => 'Siak',
                'is_active' => false,
            ]
        );

        $password = Hash::make('password');

        // Users
        $users = [
            [
                'email' => 'superadmin@viera.test',
                'name' => 'Super Admin Viera',
                'outlet_id' => null,
                'mitra_id' => null,
                'panel_access' => ['admin', 'purchasing', 'outlet', 'mitra'],
                'role' => 'super_admin',
            ],
            [
                'email' => 'purchasing@viera.test',
                'name' => 'Rizki (Manager Purchasing)',
                'outlet_id' => null,
                'mitra_id' => null,
                'panel_access' => ['purchasing', 'outlet'],
                'role' => 'manager_purchasing',
            ],
            [
                'email' => 'manager@viera.test',
                'name' => 'Desi (Manager Operasional)',
                'outlet_id' => null,
                'mitra_id' => null,
                'panel_access' => ['purchasing', 'outlet'],
                'role' => 'manager_operasional',
            ],
            [
                'email' => 'toko.panam@viera.test',
                'name' => 'Andi (Kepala Toko Panam)',
                'outlet_id' => $panam->id,
                'mitra_id' => null,
                'panel_access' => ['outlet', 'purchasing'],
                'role' => 'kepala_toko',
            ],
            [
                'email' => 'toko.sudirman@viera.test',
                'name' => 'Rina (Kepala Toko Sudirman)',
                'outlet_id' => $sudirman->id,
                'mitra_id' => null,
                'panel_access' => ['outlet', 'purchasing'],
                'role' => 'kepala_toko',
            ],
            [
                'email' => 'toko.bandara@viera.test',
                'name' => 'Fajar (Kepala Toko Bandara)',
                'outlet_id' => $bandara->id,
                'mitra_id' => null,
                'panel_access' => ['outlet', 'purchasing'],
                'role' => 'kepala_toko',
            ],
            [
                'email' => 'toko.dumai@viera.test',
                'name' => 'Nadia (Kepala Toko Dumai)',
                'outlet_id' => $dumai->id,
                'mitra_id' => null,
                'panel_access' => ['outlet', 'purchasing'],
                'role' => 'kepala_toko',
            ],
            [
                'email' => 'mitra.bolu@viera.test',
                'name' => 'Siti Aminah (Mitra Bolu Kemojo)',
                'outlet_id' => null,
                'mitra_id' => $mitraBolu->id,
                'panel_access' => ['mitra'],
                'role' => 'mitra',
            ],
            [
                'email' => 'mitra.keripik@viera.test',
                'name' => 'Hendra (Mitra Keripik Nanas)',
                'outlet_id' => null,
                'mitra_id' => $mitraKeripik->id,
                'panel_access' => ['mitra'],
                'role' => 'mitra',
            ],
            [
                'email' => 'mitra.kopi@viera.test',
                'name' => 'Budi (Mitra Kopi Liberika)',
                'outlet_id' => null,
                'mitra_id' => $mitraKopi->id,
                'panel_access' => ['mitra'],
                'role' => 'mitra',
            ],
        ];

        foreach ($users as $data) {
            $role = $data['role'];
            unset($data['role']);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, ['password' => $password])
            );

            $user->syncRoles([$role]);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
