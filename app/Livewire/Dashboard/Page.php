<?php

namespace App\Livewire\Dashboard;

use App\Models\Client;
use App\Models\Company;
use App\Services\DashboardStatsService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Page extends Component
{
    public int $year;

    public ?int $clientId = null;

    public ?int $companyId = null;

    public function mount(): void
    {
        $this->year = (int) now()->format('Y');
    }

    public function render(DashboardStatsService $statsService): View
    {
        return view('livewire.dashboard.page', [
            'stats' => $statsService->stats($this->year, $this->clientId, $this->companyId),
            'clients' => Client::orderBy('name')->get(['id', 'name']),
            'companies' => Company::orderBy('name')->get(['id', 'name']),
            'years' => range((int) now()->format('Y') + 1, 2020),
        ])->title('Dashboard');
    }
}
