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
            $table->decimal('shipping', 10, 2)->default(0)->after('total');
            $table->string('city')->nullable()->after('shipping_address');
            $table->string('country')->nullable()->after('city');
            $table->string('phone_country_code', 10)->nullable()->after('phone');
        });

        $this->backfillExistingOrders();
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping', 'city', 'country', 'phone_country_code']);
        });
    }

    protected function backfillExistingOrders(): void
    {
        $itemsTotals = DB::table('order_items')
            ->select('order_id', DB::raw('SUM(price * quantity) as items_total'))
            ->groupBy('order_id')
            ->pluck('items_total', 'order_id');

        DB::table('orders')->orderBy('id')->get()->each(function ($order) use ($itemsTotals) {
            $address = (string) $order->shipping_address;
            $phone = (string) $order->phone;
            $lowerAddress = strtolower($address);
            $lowerPhone = strtolower($phone);

            $isLegacyPakistanSample = str_contains($lowerAddress, 'pakistan')
                || str_contains($lowerAddress, 'islamabad')
                || str_contains($lowerAddress, 'karachi')
                || str_contains($lowerPhone, '+92');

            $itemsTotal = (float) ($itemsTotals[$order->id] ?? 0);

            if ($isLegacyPakistanSample) {
                $newAddress = str_ireplace('Islamabad', 'Kathmandu', $address);
                $newAddress = str_ireplace('Karachi', 'Kathmandu', $newAddress);
                $newAddress = str_ireplace('Pakistan', 'Nepal', $newAddress);
                $newAddress = preg_replace('/\b(44000|74000)\b/', '44600', $newAddress);

                DB::table('orders')->where('id', $order->id)->update([
                    'shipping' => 100.00,
                    'city' => 'Kathmandu',
                    'country' => 'Nepal',
                    'phone_country_code' => '+977',
                    'phone' => '+977 9800000000',
                    'shipping_address' => $newAddress,
                    'total' => round($itemsTotal + 100.00, 2),
                ]);
            } else {
                DB::table('orders')->where('id', $order->id)->update([
                    'shipping' => round(max($order->total - $itemsTotal, 0), 2),
                ]);
            }
        });
    }
};
