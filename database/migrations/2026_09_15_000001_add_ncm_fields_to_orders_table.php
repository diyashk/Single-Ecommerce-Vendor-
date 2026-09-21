<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('ncm_order_id')->nullable()->index()->after('invoice_number');
            $table->string('ncm_status')->nullable()->after('ncm_order_id');
            $table->string('ncm_from_branch')->nullable()->after('ncm_status');
            $table->string('ncm_to_branch')->nullable()->after('ncm_from_branch');
            $table->decimal('ncm_delivery_charge', 10, 2)->nullable()->after('ncm_to_branch');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['ncm_order_id']);
            $table->dropColumn([
                'ncm_order_id',
                'ncm_status',
                'ncm_from_branch',
                'ncm_to_branch',
                'ncm_delivery_charge',
            ]);
        });
    }
};
