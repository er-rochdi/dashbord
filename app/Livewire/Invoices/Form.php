<?php

namespace App\Livewire\Invoices;

use App\Actions\Invoices\CalculateInvoiceAmount;
use App\Actions\Invoices\GenerateInvoiceNumber;
use App\Enums\InvoiceStatus;
use App\Models\Client;
use App\Models\Company;
use App\Models\Invoice;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Form extends Component
{
    public ?Invoice $invoice = null;

    public ?string $invoice_number = null;

    public ?int $company_id = null;

    public ?int $client_id = null;

    public string $invoice_date = '';

    public ?string $due_date = null;

    public string $status = 'draft';

    public ?string $notes = null;

    public ?string $month = null;

    /**
     * @var array<int, array{designation: string, days: int|string, unit_price: string|int|float}>
     */
    public array $items = [];

    public function mount(?Invoice $invoice = null): void
    {
        $this->invoice = $invoice?->exists ? $invoice->load('items') : null;

        if ($this->invoice) {
            $this->fill($this->invoice->only(['invoice_number', 'company_id', 'client_id', 'notes', 'month']));
            $this->invoice_date = $this->invoice->invoice_date?->format('Y-m-d') ?? now()->format('Y-m-d');
            $this->due_date = $this->invoice->due_date?->format('Y-m-d');
            $this->status = $this->invoice->status->value;
            $this->items = $this->invoice->items->map(fn ($item): array => [
                'designation' => $item->designation,
                'days' => $item->days,
                'unit_price' => $item->unit_price,
            ])->values()->all();
        } else {
            $this->invoice_date = now()->format('Y-m-d');
            $this->items = [['designation' => '', 'days' => 1, 'unit_price' => '0.00']];
        }
    }

    public function addItem(): void
    {
        $this->items[] = ['designation' => '', 'days' => 1, 'unit_price' => '0.00'];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function save(CalculateInvoiceAmount $calculateInvoiceAmount, GenerateInvoiceNumber $generateInvoiceNumber): void
    {
        $data = $this->validate([
            'invoice_number' => ['nullable', 'string', 'max:255'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'client_id' => ['required', 'exists:clients,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', Rule::enum(InvoiceStatus::class)],
            'notes' => ['nullable', 'string'],
            'month' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.designation' => ['required', 'string', 'max:255'],
            'items.*.days' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $items = $data['items'];
        unset($data['items']);
        $data['amount'] = $calculateInvoiceAmount->handle($items);
        $data['invoice_number'] = $data['invoice_number'] ?: ($this->invoice?->invoice_number ?: $generateInvoiceNumber->handle());

        DB::transaction(function () use ($data, $items): void {
            $invoice = Invoice::updateOrCreate(['id' => $this->invoice?->id], $data);
            $invoice->items()->delete();
            $invoice->items()->createMany($items);
        });

        $this->redirectRoute('invoices.index', navigate: true);
    }

    public function render(CalculateInvoiceAmount $calculateInvoiceAmount): View
    {
        return view('livewire.invoices.form', [
            'clients' => Client::orderBy('name')->get(['id', 'name']),
            'companies' => Company::orderBy('name')->get(['id', 'name']),
            'statuses' => InvoiceStatus::cases(),
            'total' => $calculateInvoiceAmount->handle($this->items),
            'hasDivergence' => $this->invoice?->hasAmountDivergence() ?? false,
        ])->title($this->invoice ? 'Modifier facture' : 'Nouvelle facture');
    }
}
