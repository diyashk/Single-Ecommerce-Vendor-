<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'order_number', 'invoice_number', 'total', 'shipping', 'payment_method',
        'payment_status', 'transaction_uuid', 'esewa_ref_id', 'khalti_pidx', 'khalti_tidx',
        'paid_at', 'status', 'shipping_address', 'city', 'country', 'phone', 'phone_country_code',
        'notes',
        'ncm_order_id', 'ncm_status', 'ncm_from_branch', 'ncm_to_branch', 'ncm_delivery_charge',
        'hidden_from_customer',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'shipping' => 'decimal:2',
        'paid_at' => 'datetime',
        'ncm_delivery_charge' => 'decimal:2',
        'hidden_from_customer' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'preparing' => 'Preparing',
            'out_for_delivery' => 'Out for Delivery',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    public function assignInvoiceNumber(): void
    {
        if ($this->invoice_number) {
            return;
        }

        $this->forceFill([
            'invoice_number' => $this->buildInvoiceNumber(),
        ])->save();
    }

    public function getInvoiceDownloadNameAttribute(): string
    {
        return 'invoice-'.$this->invoice_number.'.pdf';
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'cod' => 'Cash on Delivery',
            'esewa' => 'eSewa',
            'khalti' => 'Khalti',
            default => ucfirst((string) $this->payment_method),
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'Paid',
            'unpaid' => 'Unpaid',
            'pending' => 'Pending',
            'failed' => 'Failed',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
            default => ucfirst((string) $this->payment_status),
        };
    }

    public function getNcmStatusLabelAttribute(): ?string
    {
        if (! $this->ncm_order_id) {
            return null;
        }

        return match ($this->ncm_status) {
            'Delivered' => 'Delivered',
            'Sent for Delivery' => 'Out for Delivery',
            'Sent for Pickup', 'Drop off Order Collected', 'Pickup Complete', 'Dispatched', 'Arrived' => 'In Transit',
            'Drop off Order Created', 'Order Created', 'Pickup Order Created' => 'Shipment Created',
            'Returned to Warehouse', 'Sent to Vendor' => 'Returning',
            'Cancelled' => 'Cancelled',
            'creating' => 'Creating Shipment',
            'failed' => 'Shipment Failed',
            default => $this->ncm_status ? ucfirst((string) $this->ncm_status) : 'Pending',
        };
    }

    public function ncmTimeline(): array
    {
        $steps = [
            'placed' => 'Order placed',
            'created' => 'Shipment created',
            'in_transit' => 'In transit',
            'out_for_delivery' => 'Out for delivery',
            'delivered' => 'Delivered',
        ];

        $statusToStep = [
            'Drop off Order Created' => 'created',
            'Order Created' => 'created',
            'Pickup Order Created' => 'created',
            'Sent for Pickup' => 'in_transit',
            'Drop off Order Collected' => 'in_transit',
            'Pickup Complete' => 'in_transit',
            'Dispatched' => 'in_transit',
            'Arrived' => 'in_transit',
            'Sent for Delivery' => 'out_for_delivery',
            'Delivered' => 'delivered',
        ];

        $stepKeys = array_keys($steps);
        $current = $statusToStep[$this->ncm_status] ?? null;
        $currentIndex = $current ? array_search($current, $stepKeys) : -1;

        return array_map(function ($key, $label) use ($stepKeys, $currentIndex) {
            return [
                'label' => $label,
                'completed' => array_search($key, $stepKeys) < $currentIndex,
                'current' => array_search($key, $stepKeys) === $currentIndex,
            ];
        }, $stepKeys, array_values($steps));
    }

    protected function buildInvoiceNumber(): string
    {
        $year = optional($this->created_at)->year ?? now()->year;

        return 'INV-'.$year.'-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }
}
