<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Company;
use App\Models\Deponse;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardStatsService
{
    /**
     * @return array<string, mixed>
     */
    public function stats(int $year, ?int $clientId = null, ?int $companyId = null): array
    {
        $invoices = $this->filteredInvoices($year, $clientId, $companyId);
        $deponses = $this->filteredDeponses($year, $companyId);

        return [
            'cards' => [
                'clients' => Client::count(),
                'companies' => Company::count(),
                'invoices' => (clone $invoices)->count(),
                'revenue' => (clone $invoices)->sum('amount'),
                'paid' => (clone $invoices)->where('status', 'paid')->sum('amount'),
                'unpaid' => (clone $invoices)->whereIn('status', ['sent', 'partial', 'overdue'])->sum('amount'),
                'expenses' => (clone $deponses)->sum('amount'),
                'month_expenses' => (clone $deponses)->whereMonth('date', now()->month)->sum('amount'),
            ],
            'monthly_revenue' => $this->monthlyRevenue($year, $clientId, $companyId),
            'quarterly_revenue' => $this->quarterlyRevenue($year, $clientId, $companyId),
            'status_breakdown' => (clone $invoices)
                ->select('status', DB::raw('count(*) as total'), DB::raw('sum(amount) as amount'))
                ->groupBy('status')
                ->orderBy('status')
                ->get(),
            'top_clients' => (clone $invoices)
                ->join('clients', 'clients.id', '=', 'invoices.client_id')
                ->select('clients.id', 'clients.name', DB::raw('sum(invoices.amount) as amount'), DB::raw('count(invoices.id) as invoices_count'))
                ->groupBy('clients.id', 'clients.name')
                ->orderByDesc('amount')
                ->limit(5)
                ->get(),
            'top_categories' => (clone $deponses)
                ->select('category', DB::raw('sum(amount) as amount'), DB::raw('count(*) as total'))
                ->groupBy('category')
                ->orderByDesc('amount')
                ->limit(5)
                ->get(),
        ];
    }

    private function filteredInvoices(int $year, ?int $clientId, ?int $companyId): Builder
    {
        return Invoice::query()
            ->whereYear('invoice_date', $year)
            ->when($clientId, fn (Builder $query): Builder => $query->where('client_id', $clientId))
            ->when($companyId, fn (Builder $query): Builder => $query->where('company_id', $companyId));
    }

    private function filteredDeponses(int $year, ?int $companyId): Builder
    {
        return Deponse::query()
            ->whereYear('date', $year)
            ->when($companyId, fn (Builder $query): Builder => $query->where('company_id', $companyId));
    }

    private function monthlyRevenue(int $year, ?int $clientId, ?int $companyId): Collection
    {
        $values = $this->filteredInvoices($year, $clientId, $companyId)
            ->selectRaw('month(invoice_date) as month_number, sum(amount) as amount')
            ->groupBy('month_number')
            ->pluck('amount', 'month_number');

        return collect(range(1, 12))->map(fn (int $month): array => [
            'month' => now()->month($month)->format('M'),
            'amount' => (float) ($values[$month] ?? 0),
        ]);
    }

    private function quarterlyRevenue(int $year, ?int $clientId, ?int $companyId): Collection
    {
        $values = $this->filteredInvoices($year, $clientId, $companyId)
            ->selectRaw('quarter(invoice_date) as quarter_number, sum(amount) as amount')
            ->groupBy('quarter_number')
            ->pluck('amount', 'quarter_number');

        return collect(range(1, 4))->map(fn (int $quarter): array => [
            'quarter' => 'T'.$quarter,
            'amount' => (float) ($values[$quarter] ?? 0),
        ]);
    }
}
