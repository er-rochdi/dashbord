<?php

namespace App\Http\Controllers;

use App\Actions\Invoices\GenerateInvoicePdf;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InvoicePdfController extends Controller
{
    public function show(Invoice $invoice, GenerateInvoicePdf $generateInvoicePdf): Response|View
    {
        $invoice->load(['client', 'company', 'items']);

        if (! class_exists(Pdf::class)) {
            return view('invoices.pdf', ['invoice' => $invoice]);
        }

        $path = $invoice->pdf_path ?: $generateInvoicePdf->handle($invoice);

        if (! Storage::disk('public')->exists($path)) {
            $path = $generateInvoicePdf->handle($invoice);
        }

        return response(Storage::disk('public')->get($path), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="facture-'.$invoice->id.'.pdf"',
        ]);
    }
}
