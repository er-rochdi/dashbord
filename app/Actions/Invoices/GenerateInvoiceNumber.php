<?php

namespace App\Actions\Invoices;

use App\Models\Invoice;

class GenerateInvoiceNumber
{
    public function handle(): string
    {
        $year = now()->format('Y');
        $nextId = ((int) Invoice::withTrashed()->max('id')) + 1;

        return sprintf('FAC-%s-%04d', $year, $nextId);
    }
}
