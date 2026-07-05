<?php

namespace App\Livewire\Companies;

use App\Enums\CompanyType;
use App\Models\Company;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Form extends Component
{
    use WithFileUploads;

    public ?Company $company = null;

    public string $name = '';

    public ?string $address = null;

    public ?string $phone = null;

    public ?string $email = null;

    public ?string $website = null;

    public ?string $logo = null;

    public ?TemporaryUploadedFile $logoUpload = null;

    public ?string $ice = null;

    public ?string $if = null;

    public ?string $rc = null;

    public ?string $patente = null;

    public ?string $cnie = null;

    public string $type = 'individual';

    public function mount(?Company $company = null): void
    {
        $this->company = $company?->exists ? $company : null;

        if ($this->company) {
            $this->fill($this->company->only(['name', 'address', 'phone', 'email', 'website', 'logo', 'ice', 'if', 'rc', 'patente', 'cnie']));
            $this->type = $this->company->type->value;
        }
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'ice' => ['nullable', 'string', 'max:255'],
            'if' => ['nullable', 'string', 'max:255'],
            'rc' => ['nullable', 'string', 'max:255'],
            'patente' => ['nullable', 'string', 'max:255'],
            'cnie' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::enum(CompanyType::class)],
            'logoUpload' => ['nullable', 'image', 'max:2048'],
        ]);

        unset($data['logoUpload']);

        if ($this->logoUpload) {
            $data['logo'] = $this->logoUpload->store('company-logos', 'public');
        } else {
            $data['logo'] = $this->logo;
        }

        Company::updateOrCreate(['id' => $this->company?->id], $data);

        $this->redirectRoute('companies.index', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.companies.form', ['types' => CompanyType::cases()])
            ->title($this->company ? 'Modifier entreprise' : 'Nouvelle entreprise');
    }
}
