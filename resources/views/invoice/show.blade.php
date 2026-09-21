@php
    $storeName = settings('store_name') ?: 'Tech Spot';
    $storeLogo = invoice_store_logo();
    $invoiceDate = $order->paid_at ?? $order->created_at;
    $subtotal = $order->items->sum('subtotal');
    $shipping = (float) ($order->shipping ?? 0);

    $billToLines = array_filter([
        $order->user?->name,
        $order->shipping_address,
        trim(implode(', ', array_filter([$order->city, $order->country]))),
        $order->phone ? 'Phone: ' . $order->phone : null,
        $order->user?->email ? 'Email: ' . $order->user->email : null,
    ]);

    $statusClass = match ($order->payment_status) {
        'paid' => 'status-paid',
        'unpaid', 'pending' => 'status-unpaid',
        default => 'status-failed',
    };
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Invoice {{ $order->invoice_number }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
        color: #1f2937;
        font-size: 12px;
        line-height: 1.5;
        background: #f3f4f6;
        padding: 24px;
    }

    .page {
        width: 210mm;
        min-height: 297mm;
        margin: 0 auto;
        background: #ffffff;
        padding: 28px 32px;
    }

    /* Only used on screen, never in the printed page */
    .toolbar {
        max-width: 210mm;
        margin: 0 auto 16px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    .toolbar a {
        display: inline-block;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #d1d5db;
        color: #374151;
        background: #ffffff;
    }
    .toolbar a.download { border-color: #C6A15B; background: #C6A15B; color: #ffffff; }

    /* Header */
    .invoice-header { width: 100%; margin-bottom: 28px; }
    .brand { float: left; width: 55%; }
    .brand img.logo { max-height: 52px; max-width: 52px; float: left; margin-right: 12px; }
    .brand .store-name { font-size: 22px; font-weight: 700; color: #1f2937; padding-top: 4px; }
    .brand .store-tagline { font-size: 11px; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase; }
    .invoice-meta { float: right; text-align: right; }
    .invoice-meta .title { font-size: 24px; font-weight: 700; color: #C6A15B; letter-spacing: 3px; margin-bottom: 6px; }
    .invoice-meta p { font-size: 11.5px; color: #4b5563; }
    .invoice-meta p span { color: #9ca3af; }
    .clearfix { clear: both; }

    /* Parties */
    .parties { width: 100%; margin-bottom: 24px; }
    .party { width: 48%; vertical-align: top; }
    .party h3 {
        font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase;
        color: #C6A15B; margin-bottom: 6px; border-bottom: 2px solid #f3f4f6; padding-bottom: 6px;
    }
    .party p { font-size: 12px; color: #374151; margin-bottom: 2px; }
    .party p.name { font-weight: 700; color: #1f2937; }

    /* Items */
    table.items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    table.items thead th {
        background: #1f2937; color: #ffffff; text-align: left;
        font-size: 10px; letter-spacing: 1px; text-transform: uppercase;
        padding: 9px 10px;
    }
    table.items tbody td {
        padding: 10px; border-bottom: 1px solid #e5e7eb; font-size: 12px; vertical-align: middle;
    }
    table.items td.num { text-align: right; }
    table.items .item-img { width: 38px; height: 38px; border-radius: 6px; float: left; margin-right: 10px; }
    table.items .item-name { font-weight: 600; color: #1f2937; }
    table.items .item-cat { font-size: 10px; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; }

    /* Totals */
    .totals { width: 42%; float: right; margin-bottom: 24px; }
    .totals table { width: 100%; border-collapse: collapse; }
    .totals td { padding: 6px 0; font-size: 12px; }
    .totals td.label { color: #6b7280; }
    .totals td.value { text-align: right; color: #1f2937; }
    .totals tr.grand td { border-top: 2px solid #1f2937; padding-top: 10px; }
    .totals tr.grand td.label, .totals tr.grand td.value { font-weight: 700; font-size: 14px; color: #1f2937; }

    /* Payment block */
    .payment { width: 100%; margin-bottom: 26px; border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px 16px; }
    .payment .payment-row { width: 33%; display: inline-block; vertical-align: top; }
    .payment .payment-label { font-size: 10px; letter-spacing: 1px; text-transform: uppercase; color: #9ca3af; margin-bottom: 3px; }
    .payment .payment-value { font-size: 13px; color: #1f2937; font-weight: 600; }
    .payment .payment-value.method { text-transform: uppercase; }
    .status-paid { color: #15803d; background: #dcfce7; border-radius: 999px; padding: 3px 12px; font-size: 11px; font-weight: 700; }
    .status-unpaid { color: #b45309; background: #fef3c7; border-radius: 999px; padding: 3px 12px; font-size: 11px; font-weight: 700; }
    .status-failed { color: #b91c1c; background: #fee2e2; border-radius: 999px; padding: 3px 12px; font-size: 11px; font-weight: 700; }

    /* Footer */
    .invoice-footer { width: 100%; text-align: center; margin-top: 12px; }
    .invoice-footer p { font-size: 11px; color: #9ca3af; }
    .invoice-footer .thanks { font-size: 12px; color: #C6A15B; font-weight: 700; margin-bottom: 4px; }

    @media print {
        body { background: #ffffff; padding: 0; }
        .toolbar { display: none; }
        .page { width: 100%; box-shadow: none; }
    }
</style>
</head>
<body>

@if(!($hideToolbar ?? false))
    <div class="toolbar">
        @if(isset($backUrl))
            <a href="{{ $backUrl }}">&larr; Back</a>
        @endif
        @if(isset($downloadUrl))
            <a href="{{ $downloadUrl }}" class="download">Download PDF</a>
        @endif
        <a href="#" onclick="window.print(); return false;">Print</a>
    </div>
@endif

<div class="page">
    <div class="invoice-header">
        <div class="brand">
            @if($storeLogo)
                <img src="{{ $storeLogo }}" alt="{{ $storeName }}" class="logo">
            @endif
            <div class="store-name">{{ $storeName }}</div>
            <div class="store-tagline">Premium Technology Store</div>
        </div>
        <div class="invoice-meta">
            <div class="title">INVOICE</div>
            <p><span>Invoice No:</span> {{ $order->invoice_number }}</p>
            <p><span>Invoice Date:</span> {{ $invoiceDate->format('M d, Y') }}</p>
            <p><span>Order No:</span> {{ $order->order_number }}</p>
            <p><span>Order Date:</span> {{ $order->created_at->format('M d, Y') }}</p>
        </div>
        <div class="clearfix"></div>
    </div>

    <table class="parties" cellspacing="0" cellpadding="0">
        <tr>
            <td class="party">
                <h3>From</h3>
                <p class="name">{{ $storeName }}</p>
                @if(settings('store_address'))
                    <p>{{ settings('store_address') }}</p>
                @endif
                @if(settings('store_phone'))
                    <p>Phone: {{ settings('store_phone') }}</p>
                @endif
                @if(settings('store_email'))
                    <p>Email: {{ settings('store_email') }}</p>
                @endif
            </td>
            <td class="party">
                <h3>Bill To</h3>
                @foreach($billToLines as $line)
                    <p>{!! e($line) !!}</p>
                @endforeach
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width:6%">#</th>
                <th>Item</th>
                <th style="width:10%" class="num">Qty</th>
                <th style="width:17%" class="num">Unit Price</th>
                <th style="width:18%" class="num">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
                <tr>
                    <td class="num">{{ $index + 1 }}</td>
                    <td>
                        @php($itemImage = invoice_product_image($item->product))
                        @if($itemImage)
                            <img src="{{ $itemImage }}" alt="{{ $item->product->name ?? 'Product' }}" class="item-img">
                        @endif
                        <div>
                            <span class="item-name">{{ $item->product->name ?? ('Product #' . $item->product_id) }}</span>
                            @if(isset($item->product->category) && $item->product->category)
                                <br><span class="item-cat">{{ $item->product->category->name }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="num">{{ $item->quantity }}</td>
                    <td class="num">Rs. {{ number_format($item->price, 2) }}</td>
                    <td class="num">Rs. {{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="clearfix"></div>

    <div class="totals">
        <table>
            <tr>
                <td class="label">Subtotal</td>
                <td class="value">Rs. {{ number_format($subtotal, 2) }}</td>
            </tr>
            <tr>
                <td class="label">NCM Delivery Charge</td>
                <td class="value">Rs. {{ number_format($shipping, 2) }}</td>
            </tr>
            <tr class="grand">
                <td class="label">Total</td>
                <td class="value">Rs. {{ number_format((float) $order->total, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="clearfix"></div>

    <div class="payment">
        <div class="payment-row">
            <div class="payment-label">Payment Method</div>
            <div class="payment-value method">{{ $order->payment_method_label }}</div>
        </div>
        <div class="payment-row">
            <div class="payment-label">Payment Status</div>
            <span class="{{ $statusClass }}">{{ $order->payment_status_label }}</span>
        </div>
        @if($order->payment_method === 'cod')
            <div class="payment-row">
                <div class="payment-label">Payable Amount</div>
                <div class="payment-value">Rs. {{ number_format((float) $order->total, 2) }} on delivery</div>
            </div>
        @elseif($order->payment_method === 'esewa')
            <div class="payment-row">
                <div class="payment-label">eSewa Reference</div>
                <div class="payment-value">{{ $order->esewa_ref_id ?? '—' }}</div>
            </div>
        @elseif($order->payment_method === 'khalti')
            <div class="payment-row">
                <div class="payment-label">Khalti Transaction</div>
                <div class="payment-value">{{ $order->khalti_tidx ?? '—' }}</div>
            </div>
        @endif
    </div>

    <div class="invoice-footer">
        <p class="thanks">Thank you for shopping with {{ $storeName }}!</p>
        <p>This is a computer generated invoice and does not require a signature.</p>
    </div>
</div>

</body>
</html>