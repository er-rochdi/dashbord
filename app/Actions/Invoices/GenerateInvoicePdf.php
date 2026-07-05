<?php

namespace App\Actions\Invoices;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class GenerateInvoicePdf
{
    public function handle(Invoice $invoice): string
    {
        $invoice->loadMissing(['client', 'company', 'items']);
        $path = 'invoices/facture-'.$invoice->id.'.pdf';

        if (class_exists(Pdf::class)) {
            $pdf = Pdf::loadView('invoices.pdf', ['invoice' => $invoice]);
            Storage::disk('public')->put($path, $pdf->output());
        } else {
            Storage::disk('local')->put($path.'.html', view('invoices.pdf', ['invoice' => $invoice])->render());
            $path .= '.html';
        }

        $invoice->forceFill(['pdf_path' => $path])->save();

        return $path;
    }
}
