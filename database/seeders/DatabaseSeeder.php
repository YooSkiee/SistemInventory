<?php

namespace Database\Seeders;

use App\Models\{Role, RolePermission, User, Category, Unit, Supplier, Location, Item, ItemStock, Setting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::create(['name' => 'Admin']);
        $stafRole  = Role::create(['name' => 'Staf Gudang']);
        $mgrRole   = Role::create(['name' => 'Manajer']);

        // 2. Permissions default Staf Gudang (sesuai screenshot Menu 3)
        $modules = ['master_barang', 'transaksi_masuk', 'transaksi_keluar', 'stock_opname', 'pengguna'];
        foreach ($modules as $mod) {
            RolePermission::create([
                'role_id' => $stafRole->id,
                'module' => $mod,
                'can_view' => $mod !== 'pengguna',
                'can_create' => $mod !== 'pengguna',
                'can_update' => in_array($mod, ['master_barang', 'transaksi_masuk', 'transaksi_keluar']),
                'can_delete' => $mod === 'master_barang',
            ]);
        }

        // 3. Users (sesuai screenshot Menu 3)
        User::create(['name' => 'Budi Santoso', 'username' => 'budi', 'email' => 'budi@mail.com', 'password' => Hash::make('password'), 'role_id' => $adminRole->id, 'status' => 'aktif']);
        User::create(['name' => 'Siti Aminah', 'username' => 'siti', 'email' => 'siti@mail.com', 'password' => Hash::make('password'), 'role_id' => $stafRole->id, 'status' => 'aktif']);
        User::create(['name' => 'Andi Wijaya', 'username' => 'andi', 'email' => 'andi@mail.com', 'password' => Hash::make('password'), 'role_id' => $mgrRole->id, 'status' => 'nonaktif']);
        User::create(['name' => 'Rina Putri', 'username' => 'rina', 'email' => 'rina@mail.com', 'password' => Hash::make('password'), 'role_id' => $stafRole->id, 'status' => 'aktif']);

        // 4. Kategori & Satuan
        $atk = Category::create(['code' => 'ATK', 'name' => 'Alat Tulis Kantor']);
        $elk = Category::create(['code' => 'ELK', 'name' => 'Elektronik']);
        $kbr = Category::create(['code' => 'KBR', 'name' => 'Kebersihan']);
        Category::create(['code' => 'KRT', 'name' => 'Kertas', 'parent_id' => $atk->id]);

        $rim   = Unit::create(['name' => 'Rim', 'abbreviation' => 'rim']);
        $pcs   = Unit::create(['name' => 'Pieces', 'abbreviation' => 'pcs']);
        $liter = Unit::create(['name' => 'Liter', 'abbreviation' => 'liter']);
        $box   = Unit::create(['name' => 'Box', 'abbreviation' => 'box']);

        // 5. Supplier
        Supplier::create(['code' => 'SUP-01', 'name' => 'PT Maju Jaya', 'contact_person' => 'Pak Dedi', 'phone' => '0812-0000-001', 'email' => 'maju@mail.com', 'city' => 'Medan', 'address' => 'Jl. Contoh No. 1, Medan']);
        Supplier::create(['code' => 'SUP-02', 'name' => 'CV Sinar Abadi', 'contact_person' => 'Bu Lina', 'phone' => '0813-0000-002', 'email' => 'sinar@mail.com', 'city' => 'Binjai']);

        // 6. Lokasi Hierarki (Gudang > Rak > Lokasi)
        $gu   = Location::create(['type' => 'gudang', 'code' => 'GU', 'name' => 'Gudang Utama']);
        $rakA = Location::create(['type' => 'rak', 'parent_id' => $gu->id, 'code' => 'RAK-A', 'name' => 'Rak A']);
        $locA1 = Location::create(['type' => 'lokasi', 'parent_id' => $rakA->id, 'code' => 'A-01', 'name' => 'Lokasi A-01']);
        $locA2 = Location::create(['type' => 'lokasi', 'parent_id' => $rakA->id, 'code' => 'A-02', 'name' => 'Lokasi A-02']);

        // 7. Master Barang & Stok Awal
        $brg1 = Item::create(['code' => 'BRG-001', 'name' => 'Kertas A4 80gr', 'category_id' => $atk->id, 'unit_id' => $rim->id, 'min_stock' => 20, 'default_location_id' => $locA1->id]);
        $brg2 = Item::create(['code' => 'BRG-002', 'name' => 'Tinta Printer Hitam', 'category_id' => $atk->id, 'unit_id' => $pcs->id, 'min_stock' => 10, 'default_location_id' => $locA1->id]);
        $brg3 = Item::create(['code' => 'BRG-003', 'name' => 'Kabel LAN 5m', 'category_id' => $elk->id, 'unit_id' => $pcs->id, 'min_stock' => 15, 'default_location_id' => $locA2->id]);

        ItemStock::create(['item_id' => $brg1->id, 'location_id' => $locA1->id, 'quantity' => 120]);
        ItemStock::create(['item_id' => $brg2->id, 'location_id' => $locA1->id, 'quantity' => 3]);
        ItemStock::create(['item_id' => $brg3->id, 'location_id' => $locA2->id, 'quantity' => 40]);

        // 8. Pengaturan Organisasi
        Setting::insert([
            ['key' => 'org_name', 'value' => 'PT Contoh Sejahtera'],
            ['key' => 'org_address', 'value' => 'Medan, Sumatera Utara'],
            ['key' => 'session_timeout', 'value' => '30'],
        ]);
    }
}