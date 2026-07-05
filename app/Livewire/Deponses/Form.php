<?php

namespace App\Livewire\Deponses;

use App\Enums\ExpenseCategory;
use App\Enums\PaymentMethod;
use App\Models\Company;
use App\Models\Deponse;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Form extends Component
{
    public ?Deponse $deponse = null;

    public ?int $company_id = null;

    public string $category = 'autres';

    public string $description = '';

    public string $amount = '0.00';

    public string $date = '';

    public string $payment_method = 'especes';

    public ?string $reference = null;

    public ?string $notes = null;

    public function mount(?Deponse $deponse = null): void
    {
        $this->deponse = $deponse?->exists ? $deponse : null;

        if ($this->deponse) {
            $this->fill($this->deponse->only(['company_id', 'description', 'amount', 'reference', 'notes']));
            $this->category = $this->deponse->category->value;
            $this->payment_method = $this->deponse->payment_method->value;
            $this->date = $this->deponse->date?->format('Y-m-d') ?? now()->format('Y-m-d');
        } else {
            $this->date = now()->format('Y-m-d');
        }
    }

    public function save(): void
    {
        $data = $this->validate([
            'company_id' => ['nullable', 'exists:companies,id'],
            'category' => ['required', Rule::enum(ExpenseCategory::class)],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        Deponse::updateOrCreate(['id' => $this->deponse?->id], $data);

        $this->redirectRoute('deponses.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.deponses.form', [
            'companies' => Company::orderBy('name')->get(['id', 'name']),
            'categories' => ExpenseCategory::cases(),
            'paymentMethods' => PaymentMethod::cases(),
        ])->title($this->deponse ? 'Modifier depense' : 'Nouvelle depense');
    }
}
