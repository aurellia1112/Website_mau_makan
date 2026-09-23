<?php

// database/migrations/2026_09_16_064027_update_status_enum_on_orders_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // update status
    public function up(): void
    {
        // menjalankan query untuk mengubah enum status pada tabel orders
        DB::statement("
            ALTER TABLE orders
            MODIFY status ENUM(
                'pending',
                'processing',
                'completed',
                'cancelled'
            ) NOT NULL DEFAULT 'pending'
        ");
    }

    // mengembalikan perubahan jika rollback
    public function down(): void
    {
        // mengembalikan enum status ke kondisi semula
        DB::statement("
            ALTER TABLE orders
            MODIFY status ENUM(
                'pending',
                'processing',
                'cancelled'
            ) NOT NULL DEFAULT 'pending'
        ");
    }
};