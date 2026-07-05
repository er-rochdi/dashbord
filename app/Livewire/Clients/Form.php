<?php

namespace App\Livewire\Clients;

use App\Enums\ClientType;
use App\Models\Client;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Form extends Component
{
    public ?Client $client = null;

    public string $name = '';

    public string $email = '';

    public ?string $phone = null;

    public ?string $ice = null;

    public string $type = 'individual';

    public ?string $address = null;

    public function mount(?Client $client = null): void
    {
        $this->client = $client?->exists ? $client : null;

        if ($this->client) {
            $this->fill($this->client->only(['name', 'email', 'phone', 'ice', 'address']));
            $this->type = $this->client->type->value;
        }
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('clients', 'email')->ignore($this->client?->id)],
            'phone' => ['nullable', 'string', 'max:255'],
            'ice' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::enum(ClientType::class)],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        Client::updateOrCreate(['id' => $this->client?->id], $data);

        $this->redirectRoute('clients.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.clients.form', ['types' => ClientType::cases()])
            ->title($this->client ? 'Modifier client' : 'Nouveau client');
    }
}
