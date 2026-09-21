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
            $table->string('invoice_number')->nullable()->unique();
        });

        DB::table('orders')
            ->whereNull('invoice_number')
            ->orderBy('id')
            ->chunkById(200, function ($orders) {
                foreach ($orders as $order) {
                    $year = $order->created_at ? date('Y', strtotime($order->created_at)) : date('Y');

                    DB::table('orders')
                        ->where('id', $order->id)
                        ->update([
                            'invoice_number' => 'INV-'.$year.'-'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('invoice_number');
        });
    }
};
