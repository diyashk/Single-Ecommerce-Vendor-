<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->rebuildOrdersTableSqlite();
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->enum('payment_status', ['pending', 'unpaid', 'paid', 'failed', 'cancelled', 'refunded'])
                    ->default('pending')
                    ->change();
            });
        }

        // COD orders are unpaid on placement until the admin confirms collection.
        // Legacy COD orders recorded as 'paid' were marked by an old checkout bug
        // (auto-'paid' on placement), not by any collected-payment workflow.
        DB::table('orders')
            ->where('payment_method', 'cod')
            ->update(['payment_status' => 'unpaid', 'paid_at' => null]);
    }

    protected function rebuildOrdersTableSqlite(): void
    {
        $sql = "
            CREATE TABLE orders_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                user_id INTEGER NOT NULL,
                order_number VARCHAR(255) NOT NULL UNIQUE,
                total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                payment_method VARCHAR(255) NOT NULL DEFAULT 'cod' CHECK (payment_method IN ('cod','esewa','khalti')),
                payment_status VARCHAR(255) NOT NULL DEFAULT 'pending' CHECK (payment_status IN ('pending','unpaid','paid','failed','cancelled','refunded')),
                status VARCHAR(255) NOT NULL DEFAULT 'pending',
                transaction_uuid VARCHAR(255) NULL UNIQUE,
                esewa_ref_id VARCHAR(255) NULL,
                khalti_pidx VARCHAR(255) NULL,
                khalti_tidx VARCHAR(255) NULL,
                paid_at DATETIME NULL,
                shipping_address TEXT NULL,
                phone VARCHAR(255) NULL,
                notes TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                shipping DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                city VARCHAR(255) NULL,
                country VARCHAR(255) NULL,
                phone_country_code VARCHAR(255) NULL,
                FOREIGN KEY(user_id) REFERENCES users(id)
            );
        ";

        DB::statement('PRAGMA foreign_keys = OFF');
        DB::statement($sql);

        $columns = [
            'id', 'user_id', 'order_number', 'total', 'payment_method',
            'payment_status', 'status', 'transaction_uuid', 'esewa_ref_id',
            'khalti_pidx', 'khalti_tidx', 'paid_at', 'shipping_address',
            'phone', 'notes', 'created_at', 'updated_at', 'shipping',
            'city', 'country', 'phone_country_code',
        ];

        $copy = 'INSERT INTO orders_new ('.implode(', ', $columns).') '
            .'SELECT '.implode(', ', $columns).' FROM orders';

        DB::statement($copy);
        DB::statement('DROP TABLE orders');
        DB::statement('ALTER TABLE orders_new RENAME TO orders');
        DB::statement('PRAGMA foreign_keys = ON');
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->restorePaymentStatusEnumSqlite();
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->enum('payment_status', ['pending', 'paid', 'failed', 'cancelled', 'refunded'])
                    ->default('pending')
                    ->change();
            });
        }
    }

    protected function restorePaymentStatusEnumSqlite(): void
    {
        $sql = "
            CREATE TABLE orders_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                user_id INTEGER NOT NULL,
                order_number VARCHAR(255) NOT NULL UNIQUE,
                total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                payment_method VARCHAR(255) NOT NULL DEFAULT 'cod' CHECK (payment_method IN ('cod','esewa','khalti')),
                payment_status VARCHAR(255) NOT NULL DEFAULT 'pending' CHECK (payment_status IN ('pending','paid','failed','cancelled','refunded')),
                status VARCHAR(255) NOT NULL DEFAULT 'pending',
                transaction_uuid VARCHAR(255) NULL UNIQUE,
                esewa_ref_id VARCHAR(255) NULL,
                khalti_pidx VARCHAR(255) NULL,
                khalti_tidx VARCHAR(255) NULL,
                paid_at DATETIME NULL,
                shipping_address TEXT NULL,
                phone VARCHAR(255) NULL,
                notes TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                shipping DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                city VARCHAR(255) NULL,
                country VARCHAR(255) NULL,
                phone_country_code VARCHAR(255) NULL,
                FOREIGN KEY(user_id) REFERENCES users(id)
            );
        ";

        DB::statement('PRAGMA foreign_keys = OFF');
        DB::statement($sql);

        $columns = [
            'id', 'user_id', 'order_number', 'total', 'payment_method',
            'payment_status', 'status', 'transaction_uuid', 'esewa_ref_id',
            'khalti_pidx', 'khalti_tidx', 'paid_at', 'shipping_address',
            'phone', 'notes', 'created_at', 'updated_at', 'shipping',
            'city', 'country', 'phone_country_code',
        ];

        $copy = 'INSERT INTO orders_new ('.implode(', ', $columns).') '
            .'SELECT '.implode(', ', $columns).' FROM orders';

        DB::statement($copy);
        DB::statement('DROP TABLE orders');
        DB::statement('ALTER TABLE orders_new RENAME TO orders');
        DB::statement('PRAGMA foreign_keys = ON');
    }
};
