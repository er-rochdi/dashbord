<div class="page-shell">
    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
        <div>
            <h1 class="page-title">Factures</h1>
            <p class="mt-0.5 text-sm text-gray-500">Suivi des factures, statuts, PDF et montants historiques.</p>
        </div>
        <a href="{{ route('invoices.create') }}" wire:navigate class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-green-700 sm:w-auto">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Nouvelle facture
        </a>
    </div>

    <div class="panel p-4">
        <div class="grid gap-3 xl:grid-cols-[1fr_170px_190px_190px_130px]">
            <label class="flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 transition-all focus-within:border-green-400 focus-within:ring-2 focus-within:ring-green-100">
                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input wire:model.live.debounce.300ms="search" placeholder="Numero, client, entreprise..." class="min-w-0 flex-1 bg-transparent text-sm text-gray-600 placeholder-gray-400 outline-none">
            </label>
            <select wire:model.live="status" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600 outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"><option value="">Tous statuts</option>@foreach ($statuses as $status)<option value="{{ $status->value }}">{{ $status->label() }}</option>@endforeach</select>
            <select wire:model.live="clientId" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600 outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"><option value="">Tous clients</option>@foreach ($clients as $client)<option value="{{ $client->id }}">{{ $client->name }}</option>@endforeach</select>
            <select wire:model.live="companyId" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600 outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"><option value="">Toutes entreprises</option>@foreach ($companies as $company)<option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach</select>
            <label class="flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-600"><input wire:model.live="withTrashed" type="checkbox" class="rounded border-gray-300 text-green-600 focus:ring-green-500"> Archives</label>
        </div>
    </div>

    <div class="responsive-table">
        <table>
            <thead><tr class="border-b border-gray-100 bg-gray-50"><th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Facture</th><th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Client</th><th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Entreprise</th><th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Montant</th><th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Statut</th><th class="px-5 py-3"></th></tr></thead>
            <tbody class="divide-y divide-gray-50">
            @forelse ($invoices as $invoice)
                <tr wire:key="invoice-{{ $invoice->id }}" class="transition-colors hover:bg-gray-50 {{ $invoice->trashed() ? 'bg-red-50/40' : '' }}">
                    <td data-label="Facture" class="px-5 py-4">
                        <p class="font-semibold text-gray-900">{{ $invoice->invoice_number ?: '#'.str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-xs text-gray-400">{{ $invoice->invoice_date?->format('d/m/Y') }}</p>
                        @if ($invoice->hasAmountDivergence())
                            <span class="mt-1 inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">Montant divergent</span>
                        @endif
                    </td>
                    <td data-label="Client" class="px-5 py-4 text-gray-600">{{ $invoice->client?->name }}</td>
                    <td data-label="Entreprise" class="px-5 py-4 text-gray-600">{{ $invoice->company?->name }}</td>
                    <td data-label="Montant" class="px-5 py-4 font-semibold text-gray-900">{{ number_format($invoice->amount, 2, ',', ' ') }} DH</td>
                    <td data-label="Statut" class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $invoice->status->badgeClass() }}">{{ $invoice->status->label() }}</span></td>
                    <td class="actions-cell px-5 py-4 text-right">
                        @if ($invoice->trashed())
                            <button wire:click="restore({{ $invoice->id }})" class="rounded-lg bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 hover:bg-green-100">Restaurer</button>
                        @else
                            <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="rounded-lg bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 hover:bg-green-100">PDF</a>
                            <a href="{{ route('invoices.edit', $invoice) }}" wire:navigate class="ml-2 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Editer</a>
                            <button wire:click="delete({{ $invoice->id }})" wire:confirm="Archiver cette facture ?" class="ml-2 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">Archiver</button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">Aucune facture.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel overflow-x-auto px-4 py-3">{{ $invoices->links() }}</div>
</div>
