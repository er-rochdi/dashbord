<?php

namespace App\Livewire\Deponses;

use App\Enums\ExpenseCategory;
use App\Enums\PaymentMethod;
use App\Models\Company;
use App\Models\Deponse;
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

    public string $category = '';

    public string $paymentMethod = '';

    public string $companyId = '';

    public bool $withTrashed = false;

    public function delete(int $deponseId): void
    {
        Deponse::findOrFail($deponseId)->delete();
    }

    public function restore(int $deponseId): void
    {
        Deponse::withTrashed()->findOrFail($deponseId)->restore();
    }

    public function render(): View
    {
        return view('livewire.deponses.index', [
            'deponses' => Deponse::query()
                ->withTrashed($this->withTrashed)
                ->with('company')
                ->when($this->category !== '', fn (Builder $query): Builder => $query->where('category', $this->category))
                ->when($this->paymentMethod !== '', fn (Builder $query): Builder => $query->where('payment_method', $this->paymentMethod))
                ->when($this->companyId !== '', fn (Builder $query): Builder => $query->where('company_id', $this->companyId))
                ->when($this->search !== '', function (Builder $query): void {
                    $query->where('description', 'like', '%'.$this->search.'%')
                        ->orWhere('reference', 'like', '%'.$this->search.'%');
                })
                ->latest('date')
                ->paginate(12),
            'categories' => ExpenseCategory::cases(),
            'paymentMethods' => PaymentMethod::cases(),
            'companies' => Company::orderBy('name')->get(['id', 'name']),
        ])->title('Depenses');
    }
}
