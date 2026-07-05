<?php

namespace App\Livewire\Companies;

use App\Enums\CompanyType;
use App\Models\Company;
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

    public string $type = '';

    public bool $withTrashed = false;

    public function delete(int $companyId): void
    {
        Company::findOrFail($companyId)->delete();
    }

    public function restore(int $companyId): void
    {
        Company::withTrashed()->findOrFail($companyId)->restore();
    }

    public function render(): View
    {
        return view('livewire.companies.index', [
            'companies' => Company::query()
                ->withTrashed($this->withTrashed)
                ->withCount(['invoices', 'deponses'])
                ->when($this->type !== '', fn (Builder $query): Builder => $query->where('type', $this->type))
                ->when($this->search !== '', function (Builder $query): void {
                    $query->where(function (Builder $query): void {
                        $query->where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('email', 'like', '%'.$this->search.'%')
                            ->orWhere('phone', 'like', '%'.$this->search.'%')
                            ->orWhere('ice', 'like', '%'.$this->search.'%')
                            ->orWhere('if', 'like', '%'.$this->search.'%')
                            ->orWhere('rc', 'like', '%'.$this->search.'%')
                            ->orWhere('patente', 'like', '%'.$this->search.'%')
                            ->orWhere('cnie', 'like', '%'.$this->search.'%');
                    });
                })
                ->orderBy('name')
                ->paginate(12),
            'types' => CompanyType::cases(),
        ])->title('Entreprises');
    }
}
