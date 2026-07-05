<?php

namespace App\Livewire\Clients;

use App\Enums\ClientType;
use App\Models\Client;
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

    public function delete(int $clientId): void
    {
        Client::findOrFail($clientId)->delete();
    }

    public function restore(int $clientId): void
    {
        Client::withTrashed()->findOrFail($clientId)->restore();
    }

    public function render(): View
    {
        $clients = Client::query()
            ->withTrashed($this->withTrashed)
            ->withCount('invoices')
            ->withSum('invoices', 'amount')
            ->when($this->type !== '', fn (Builder $query): Builder => $query->where('type', $this->type))
            ->when($this->search !== '', function (Builder $query): void {
                $query->where(function (Builder $query): void {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%')
                        ->orWhere('phone', 'like', '%'.$this->search.'%')
                        ->orWhere('ice', 'like', '%'.$this->search.'%')
                        ->orWhere('address', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.clients.index', [
            'clients' => $clients,
            'types' => ClientType::cases(),
        ])->title('Clients');
    }
}
