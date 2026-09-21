<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', ['cod', 'esewa'])->default('cod')->after('total');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'cancelled', 'refunded'])->default('pending')->after('payment_method');
            $table->string('transaction_uuid')->nullable()->unique()->after('payment_status');
            $table->string('esewa_ref_id')->nullable()->after('transaction_uuid');
            $table->timestamp('paid_at')->nullable()->after('esewa_ref_id');
        });

        DB::table('orders')->update([
            'payment_status' => 'paid',
        ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['transaction_uuid']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'transaction_uuid',
                'esewa_ref_id',
                'paid_at',
            ]);
        });
    }
};
