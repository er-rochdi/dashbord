<div class="page-shell">
    <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
        <div>
            <h1 class="page-title">Tableau de Bord</h1>
            <p class="mt-0.5 text-sm text-gray-500">Suivi des clients, factures, revenus et depenses de l'activite.</p>
        </div>
        <div class="grid w-full gap-3 sm:grid-cols-2 xl:w-auto xl:grid-cols-none xl:flex xl:flex-wrap xl:items-center">
            <select wire:model.live="year" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 xl:w-28">
                @foreach ($years as $availableYear)
                    <option value="{{ $availableYear }}">{{ $availableYear }}</option>
                @endforeach
            </select>
            <select wire:model.live="clientId" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 xl:w-48">
                <option value="">Tous les clients</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="companyId" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100 xl:w-56">
                <option value="">Toutes les entreprises</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                @endforeach
            </select>
            <div class="flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm sm:col-span-2 xl:col-span-1">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ now()->translatedFormat('d M Y') }}
            </div>
        </div>
    </div>

    @php
        $cards = $stats['cards'];
        $monthly = $stats['monthly_revenue'];
        $quarters = $stats['quarterly_revenue'];
        $maxMonthly = max(1, (float) $monthly->max('amount'));
        $activeMonth = now()->month;
        $cardGrid = [
            ['label' => 'Total Clients', 'value' => number_format($cards['clients']), 'sub' => 'Clients actifs enregistres', 'tone' => 'bg-blue-50 text-blue-600', 'trend' => 'Base clients'],
            ['label' => 'Chiffre d\'Affaires '.$year, 'value' => number_format($cards['revenue'], 2, ',', ' ').' DH', 'sub' => 'Somme des factures', 'tone' => 'bg-green-50 text-green-600', 'trend' => 'Revenus'],
            ['label' => 'Factures', 'value' => number_format($cards['invoices']), 'sub' => 'Nombre de factures en '.$year, 'tone' => 'bg-indigo-50 text-indigo-600', 'trend' => 'Documents'],
            ['label' => 'Montant Paye', 'value' => number_format($cards['paid'], 2, ',', ' ').' DH', 'sub' => 'Paiements recus', 'tone' => 'bg-emerald-50 text-emerald-600', 'trend' => 'Encaisse'],
            ['label' => 'Envoye / non paye', 'value' => number_format($cards['unpaid'], 2, ',', ' ').' DH', 'sub' => 'Sent, partial, overdue', 'tone' => 'bg-yellow-50 text-yellow-600', 'trend' => 'A suivre'],
            ['label' => 'Entreprises', 'value' => number_format($cards['companies']), 'sub' => 'Entreprises enregistrees', 'tone' => 'bg-gray-50 text-gray-600', 'trend' => 'Emetteurs'],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-5">
        <div class="panel p-4 sm:p-5 xl:col-span-2">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50">
                        <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </span>
                    <span class="font-semibold text-gray-700">Chiffre d'Affaires</span>
                </div>
                <span class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-medium text-gray-600">{{ $year }}</span>
            </div>
            <div class="mt-4">
                <p class="break-words text-2xl font-bold text-gray-900 sm:text-3xl">{{ number_format($cards['revenue'], 2, ',', ' ') }} DH</p>
                <p class="mt-1 text-sm">
                    <span class="font-semibold text-green-600">{{ number_format($cards['paid'], 2, ',', ' ') }} DH payes</span>
                    <span class="ml-1 text-gray-400">sur la periode filtree</span>
                </p>
            </div>
            <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('invoices.create') }}" wire:navigate class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-green-600 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-green-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Nouvelle facture
                </a>
                <a href="{{ route('deponses.create') }}" wire:navigate class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-200 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    Depense
                </a>
            </div>

            <div class="mt-5">
                <div class="mb-3 flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-800">Totaux trimestriels</p>
                    <span class="text-xs font-semibold text-green-600">{{ number_format($quarters->sum('amount'), 2, ',', ' ') }} DH</span>
                </div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ($quarters as $quarter)
                        <div wire:key="quarter-{{ $quarter['quarter'] }}" class="rounded-xl border border-gray-100 bg-gray-50 p-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-gray-700">{{ $quarter['quarter'] }}</span>
                                <span class="rounded-full bg-white px-2 py-0.5 text-[11px] font-semibold text-gray-500">{{ $year }}</span>
                            </div>
                            <p class="mt-2 text-sm font-bold text-gray-900">{{ number_format($quarter['amount'], 2, ',', ' ') }} DH</p>
                            <p class="mt-0.5 text-[11px] font-medium text-green-500">Revenus</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-5 xl:col-span-3">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="panel p-4 sm:p-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-50">
                                <svg class="h-5 w-5 text-orange-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v-1m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <span class="text-sm font-semibold text-gray-700">Total Depenses</span>
                        </div>
                    </div>
                    <p class="mt-4 break-words text-xl font-bold text-gray-900 sm:text-2xl">{{ number_format($cards['expenses'], 2, ',', ' ') }} DH</p>
                    <p class="mt-1 text-sm"><span class="font-semibold text-red-500">{{ number_format($cards['month_expenses'], 2, ',', ' ') }} DH</span><span class="ml-1 text-gray-400">ce mois</span></p>
                </div>

                <div class="panel p-4 sm:p-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50">
                                <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <span class="text-sm font-semibold text-gray-700">Net estime</span>
                        </div>
                    </div>
                    <p class="mt-4 break-words text-xl font-bold text-gray-900 sm:text-2xl">{{ number_format($cards['revenue'] - $cards['expenses'], 2, ',', ' ') }} DH</p>
                    <p class="mt-1 text-sm"><span class="font-semibold text-green-600">{{ number_format($cards['invoices']) }}</span><span class="ml-1 text-gray-400">factures incluses</span></p>
                </div>
            </div>

            <div class="panel flex-1 p-4 sm:p-5">
                <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                        </svg>
                        <span class="font-semibold text-gray-800">Revenus Mensuels</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-1.5"><span class="inline-block h-2.5 w-2.5 rounded-sm bg-green-600"></span><span class="text-xs text-gray-500">Revenus</span></div>
                        <span class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-medium text-gray-600">{{ $year }}</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <div class="flex min-w-[520px] gap-3">
                    <div class="flex w-12 shrink-0 flex-col justify-between pb-5 text-right text-[10px] text-gray-400" style="height: 130px">
                        <span>{{ number_format($maxMonthly, 0, ',', ' ') }}</span>
                        <span>{{ number_format($maxMonthly * .75, 0, ',', ' ') }}</span>
                        <span>{{ number_format($maxMonthly * .5, 0, ',', ' ') }}</span>
                        <span>{{ number_format($maxMonthly * .25, 0, ',', ' ') }}</span>
                        <span>0</span>
                    </div>
                    <div class="flex flex-1 flex-col">
                        <div class="relative flex items-end gap-1.5" style="height: 110px">
                            @foreach ($monthly as $index => $month)
                                @php $height = max(3, ((float) $month['amount'] / $maxMonthly) * 110); @endphp
                                <div wire:key="month-bar-{{ $month['month'] }}" class="relative flex-1" style="height: {{ $height }}px">
                                    @if ($index + 1 === $activeMonth)
                                        <div class="absolute -top-10 left-1/2 z-10 -translate-x-1/2 whitespace-nowrap rounded-lg bg-gray-900 px-2 py-1.5 text-center shadow-lg">
                                            <p class="text-[9px] font-medium text-gray-400">Revenus</p>
                                            <p class="text-[10px] font-bold text-white">{{ number_format($month['amount'], 2, ',', ' ') }} DH</p>
                                            <div class="absolute left-1/2 top-full -translate-x-1/2 border-4 border-transparent border-t-gray-900"></div>
                                        </div>
                                        <div class="h-full w-full rounded-t-md bg-green-600"></div>
                                    @else
                                        <div class="h-full w-full rounded-t-md bg-green-100"></div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-1.5 flex gap-1.5">
                            @foreach ($monthly as $index => $month)
                                <span wire:key="month-label-{{ $month['month'] }}" class="flex-1 text-center text-[10px] {{ $index + 1 === $activeMonth ? 'font-bold text-gray-800' : 'text-gray-400' }}">{{ $month['month'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-5">
        <div class="panel p-4 sm:p-5 xl:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-50">
                        <svg class="h-5 w-5 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </span>
                    <span class="font-semibold text-gray-800">Apercu Facturation</span>
                </div>
            </div>
            <div class="space-y-4">
                @foreach ($cardGrid as $card)
                    <div wire:key="dashboard-card-{{ $card['label'] }}" class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                        <div class="mb-3 flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $card['tone'] }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-gray-800">{{ $card['label'] }}</p>
                                <p class="text-xs text-gray-400">{{ $card['sub'] }}</p>
                            </div>
                            <span class="text-right text-sm font-bold text-gray-900">{{ $card['value'] }}</span>
                        </div>
                        <div class="h-1.5 w-full rounded-full bg-gray-200">
                            <div class="h-1.5 rounded-full bg-green-500" style="width: 62%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="panel p-4 sm:p-5 xl:col-span-3">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4"/>
                    </svg>
                    <span class="font-semibold text-gray-800">Top 5 Meilleurs Clients</span>
                </div>
                <a href="{{ route('clients.index') }}" wire:navigate class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition-colors hover:bg-gray-50">Voir clients</a>
            </div>

            <div class="responsive-table md:overflow-visible md:rounded-none md:bg-transparent md:shadow-none">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="pb-2 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Client</th>
                        <th class="pb-2 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Factures</th>
                        <th class="pb-2 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Total Facture</th>
                        <th class="pb-2 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($stats['top_clients'] as $client)
                        <tr wire:key="top-client-{{ $client->id }}" class="transition-colors hover:bg-gray-50">
                            <td data-label="Client" class="py-3 pr-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-green-500 text-xs font-bold text-white">{{ \Illuminate\Support\Str::of($client->name)->substr(0, 1)->upper() }}</span>
                                    <span class="text-sm font-medium text-gray-800">{{ $client->name }}</span>
                                </div>
                            </td>
                            <td data-label="Factures" class="whitespace-nowrap py-3 pr-4 text-sm text-gray-500">{{ $client->invoices_count }} factures</td>
                            <td data-label="Total facture" class="whitespace-nowrap py-3 pr-4 text-sm font-semibold text-gray-900">{{ number_format($client->amount, 2, ',', ' ') }} DH</td>
                            <td data-label="Statut" class="py-3 pr-4">
                                <span class="flex items-center gap-1.5 text-sm font-medium text-green-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                    Actif
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-sm text-gray-500">Aucun client facture pour cette periode.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <div>
                    <h3 class="mb-3 text-sm font-semibold text-gray-800">Factures par Statut</h3>
                    <div class="space-y-2">
                        @forelse ($stats['status_breakdown'] as $status)
                            <div wire:key="status-{{ $status->status }}" class="flex items-center justify-between rounded-xl bg-gray-50 px-3 py-2 text-sm">
                                <span class="text-gray-600">{{ $status->status }}</span>
                                <span class="font-semibold text-gray-900">{{ $status->total }} - {{ number_format($status->amount, 2, ',', ' ') }} DH</span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Aucune facture.</p>
                        @endforelse
                    </div>
                </div>
                <div>
                    <h3 class="mb-3 text-sm font-semibold text-gray-800">Top Categories Depenses</h3>
                    <div class="space-y-2">
                        @forelse ($stats['top_categories'] as $category)
                            <div wire:key="category-{{ $category->category }}" class="flex items-center justify-between rounded-xl bg-gray-50 px-3 py-2 text-sm">
                                <span class="text-gray-600">{{ $category->category }}</span>
                                <span class="font-semibold text-gray-900">{{ number_format($category->amount, 2, ',', ' ') }} DH</span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Aucune depense.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
