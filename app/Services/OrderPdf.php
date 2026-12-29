<?php

namespace App\Services;

use App\Models\Order;

class OrderPdf
{
    public function __construct(private PdfRenderer $renderer) {}

    public function render(Order $order): string
    {
        return $this->renderer->render('pdf.order', ['order' => $order]);
    }

    public function filename(Order $order): string
    {
        return "demande-{$order->reference}.pdf";
    }
}
