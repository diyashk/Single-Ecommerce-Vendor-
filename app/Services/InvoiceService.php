<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    public function html(Order $order): string
    {
        return view('invoice.show', [
            'order' => $order,
            'hideToolbar' => true,
        ])->render();
    }

    public function download(Order $order)
    {
        return Pdf::loadHtml($this->html($order))
            ->setPaper('a4')
            ->download($order->invoice_download_name);
    }
}
