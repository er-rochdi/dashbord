<?php

namespace App\Livewire\Invoices;

use App\Actions\Invoices\GenerateInvoicePdf;
use App\Enums\InvoiceStatus;
use App\Models\Client;
use App\Models\Company;
use App\Models\Invoice;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public string $clientId = '';

    public string $companyId = '';

    public bool $withTrashed = false;

    public function delete(int $invoiceId): void
    {
        Invoice::findOrFail($invoiceId)->delete();
    }

    public function restore(int $invoiceId): void
    {
        Invoice::withTrashed()->findOrFail($invoiceId)->restore();
    }

    public function generatePdf(int $invoiceId, GenerateInvoicePdf $generateInvoicePdf): void
    {
        $generateInvoicePdf->handle(Invoice::withTrashed()->findOrFail($invoiceId));
    }

    public function render(): View
    {
        return view('livewire.invoices.index', [
            'invoices' => Invoice::query()
                ->withTrashed($this->withTrashed)
                ->with(['client', 'company', 'items'])
                ->when($this->status !== '', fn (Builder $query): Builder => $query->where('status', $this->status))
                ->when($this->clientId !== '', fn (Builder $query): Builder => $query->where('client_id', $this->clientId))
                ->when($this->companyId !== '', fn (Builder $query): Builder => $query->where('company_id', $this->companyId))
                ->when($this->search !== '', function (Builder $query): void {
                    $query->where('invoice_number', 'like', '%'.$this->search.'%')
                        ->orWhereHas('client', fn (Builder $query): Builder => $query->where('name', 'like', '%'.$this->search.'%'))
                        ->orWhereHas('company', fn (Builder $query): Builder => $query->where('name', 'like', '%'.$this->search.'%'));
                })
                ->latest('invoice_date')
                ->paginate(12),
            'statuses' => InvoiceStatus::cases(),
            'clients' => Client::orderBy('name')->get(['id', 'name']),
            'companies' => Company::orderBy('name')->get(['id', 'name']),
        ])->title('Factures');
    }
}
