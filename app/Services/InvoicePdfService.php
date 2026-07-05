<?php

namespace App\Services;

use App\Actions\Invoices\GenerateInvoicePdf;
use App\Models\Invoice;

class InvoicePdfService
{
    public function __construct(private readonly GenerateInvoicePdf $generateInvoicePdf) {}

    public function generate(Invoice $invoice): string
    {
        return $this->generateInvoicePdf->handle($invoice);
    }
}
