<div class="page-shell">
    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
        <div>
            <h1 class="page-title">Clients</h1>
            <p class="mt-0.5 text-sm text-gray-500">Recherche, suivi et archivage des clients factures.</p>
        </div>
        <a href="{{ route('clients.create') }}" wire:navigate class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-green-700 sm:w-auto">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Nouveau client
        </a>
    </div>

    <div class="panel p-4">
        <div class="grid gap-3 md:grid-cols-[1fr_220px_180px]">
            <label class="flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 transition-all focus-within:border-green-400 focus-within:ring-2 focus-within:ring-green-100">
                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input wire:model.live.debounce.300ms="search" placeholder="Rechercher client..." class="min-w-0 flex-1 bg-transparent text-sm text-gray-600 placeholder-gray-400 outline-none">
            </label>
            <select wire:model.live="type" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600 outline-none transition-all focus:border-green-400 focus:ring-2 focus:ring-green-100">
                <option value="">Tous les types</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                @endforeach
            </select>
            <label class="flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-600">
                <input wire:model.live="withTrashed" type="checkbox" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                Archives incluses
            </label>
        </div>
    </div>

    <div class="responsive-table">
        <table>
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Client</th>
                    <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Email</th>
                    <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Type</th>
                    <th class="px-5 py-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">Total facture</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
            @forelse ($clients as $client)
                <tr wire:key="client-{{ $client->id }}" class="transition-colors hover:bg-gray-50 {{ $client->trashed() ? 'bg-red-50/40' : '' }}">
                    <td data-label="Client" class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-100 text-xs font-bold text-green-700">{{ \Illuminate\Support\Str::of($client->name)->substr(0, 1)->upper() }}</span>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $client->name }}</p>
                                <p class="text-xs text-gray-400">{{ $client->phone ?: 'Telephone non renseigne' }} {{ $client->ice ? '- ICE '.$client->ice : '' }}</p>
                            </div>
                        </div>
                    </td>
                    <td data-label="Email" class="break-all px-5 py-4 text-gray-600">{{ $client->email }}</td>
                    <td data-label="Type" class="px-5 py-4"><span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">{{ $client->type?->label() }}</span></td>
                    <td data-label="Total facture" class="px-5 py-4 font-semibold text-gray-900">{{ number_format($client->invoices_sum_amount ?? 0, 2, ',', ' ') }} DH</td>
                    <td class="actions-cell px-5 py-4 text-right">
                        @if ($client->trashed())
                            <button wire:click="restore({{ $client->id }})" class="rounded-lg bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 hover:bg-green-100">Restaurer</button>
                        @else
                            <a href="{{ route('clients.edit', $client) }}" wire:navigate class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Editer</a>
                            <button wire:click="delete({{ $client->id }})" wire:confirm="Archiver ce client ?" class="ml-2 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">Archiver</button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-500">Aucun client.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel overflow-x-auto px-4 py-3">
        {{ $clients->links() }}
    </div>
</div>
