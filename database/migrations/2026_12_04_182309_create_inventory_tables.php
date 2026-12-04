<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Roles & Permissions (Menu 3b)
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Admin, Staf Gudang, Manajer
            $table->timestamps();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->string('module'); // master_barang, transaksi_masuk, transaksi_keluar, stock_opname, pengguna, dll
            $table->boolean('can_view')->default(false);
            $table->boolean('can_create')->default(false);
            $table->boolean('can_update')->default(false);
            $table->boolean('can_delete')->default(false);
            $table->timestamps();
            $table->unique(['role_id', 'module']);
        });

        // Modifikasi tabel users bawaan Laravel (Menu 3)
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->foreignId('role_id')->nullable()->after('email')->constrained()->nullOnDelete();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('role_id');
        });

        // 2. Kategori Barang - Struktur Pohon (Menu 5)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->foreignId('parent_id')->nullable()->constrained('categories')->restrictOnDelete();
            $table->timestamps();
        });

        // 3. Satuan Barang (Menu 6)
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Pieces, Box, Unit
            $table->string('abbreviation', 20); // pcs, box, unit
            $table->timestamps();
        });

        // 4. Data Supplier (Menu 7)
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // SUP-01
            $table->string('name');
            $table->string('contact_person')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        // 5. Data Lokasi / Gudang - Hierarki Gudang > Rak > Lokasi (Menu 8)
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['gudang', 'rak', 'lokasi']);
            $table->foreignId('parent_id')->nullable()->constrained('locations')->restrictOnDelete();
            $table->string('code', 30)->unique(); // GU, A-01
            $table->string('name');
            $table->timestamps();
        });

        // 6. Master Data Barang (Menu 4)
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // BRG-001
            $table->string('name');
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('unit_id')->constrained()->restrictOnDelete();
            $table->integer('min_stock')->default(0);
            $table->foreignId('default_location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->timestamps();
        });

        // 7. Stok Aktual per Barang & Lokasi (Menu 8 & 11)
        Schema::create('item_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->integer('quantity')->default(0);
            $table->timestamps();
            $table->unique(['item_id', 'location_id']);
        });

        // 8. Transaksi Barang Masuk (Menu 9)
        Schema::create('incoming_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number', 30)->unique(); // BM-0045
            $table->date('transaction_date');
            $table->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $table->string('reference_doc')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['draf', 'selesai'])->default('selesai');
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('incoming_transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incoming_transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->integer('quantity');
            $table->timestamps();
        });

        // 9. Transaksi Barang Keluar (Menu 10)
        Schema::create('outgoing_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number', 30)->unique(); // BK-0045
            $table->date('transaction_date');
            $table->string('destination'); // Bagian Produksi, Bagian Umum, Bagian IT
            $table->string('reference_doc')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['draf', 'selesai'])->default('selesai');
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('outgoing_transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outgoing_transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->integer('quantity');
            $table->timestamps();
        });

        // 10. Kartu Stok / Mutasi Stok (Menu 11 & 13)
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->enum('type', ['masuk', 'keluar', 'opname']);
            $table->integer('qty_in')->default(0);
            $table->integer('qty_out')->default(0);
            $table->integer('balance'); // Saldo akhir setelah mutasi
            $table->string('reference_number', 30)->nullable(); // BM-0044, BK-0031, SO-0007
            $table->string('description')->nullable();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });

        // 11. Stock Opname (Menu 12)
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('opname_number', 30)->unique(); // SO-0007
            $table->date('opname_date');
            $table->foreignId('warehouse_id')->constrained('locations')->restrictOnDelete();
            $table->enum('status', ['draf', 'disesuaikan'])->default('draf');
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('stock_opname_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->integer('system_stock');
            $table->integer('physical_stock');
            $table->integer('difference'); // physical - system
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // 12. Notifikasi (Menu 14)
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['stok_minimum', 'transaksi', 'opname']);
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->string('link')->nullable();
            $table->timestamps();
        });

        // 13. Audit Log (Menu 16)
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action'); // Tambah, Ubah, Hapus, Login, Logout, Sesuaikan
            $table->string('module'); // Master Barang, Barang Keluar, Supplier, Autentikasi, Stock Opname
            $table->string('description');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        // 14. Pengaturan Sistem (Menu 15)
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('stock_opname_items');
        Schema::dropIfExists('stock_opnames');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('outgoing_transaction_items');
        Schema::dropIfExists('outgoing_transactions');
        Schema::dropIfExists('incoming_transaction_items');
        Schema::dropIfExists('incoming_transactions');
        Schema::dropIfExists('item_stocks');
        Schema::dropIfExists('items');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('units');
        Schema::dropIfExists('categories');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['username', 'role_id', 'status']);
        });
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('roles');
    }
};