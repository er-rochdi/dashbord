<form wire:submit="save" class="mx-auto max-w-7xl space-y-4 sm:space-y-5">
    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
        <div>
            <h1 class="page-title">{{ $invoice ? 'Modifier facture' : 'Nouvelle facture' }}</h1>
            <p class="mt-0.5 text-sm text-gray-500">Informations facture, client, entreprise et lignes detaillees.</p>
        </div>
        <div class="panel w-full px-4 py-3 text-left sm:w-auto sm:px-5 sm:text-right">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total net</p>
            <p class="break-words text-xl font-bold text-gray-900 sm:text-2xl">{{ number_format($total, 2, ',', ' ') }} DH</p>
        </div>
    </div>

    @if ($hasDivergence)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-medium text-amber-800 shadow-sm">Cette facture existante a un montant historique different de la somme de ses lignes. Aucune correction automatique n'est appliquee avant enregistrement.</div>
    @endif

    <section class="panel panel-padding">
        <div class="mb-5 flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50 text-green-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586L19 8.414V19a2 2 0 01-2 2z"/></svg>
            </span>
            <h2 class="font-semibold text-gray-800">Details facture</h2>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <label class="block text-sm font-semibold text-gray-700">Numero<input wire:model="invoice_number" placeholder="Auto si vide" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Client<select wire:model="client_id" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"><option value="">Choisir</option>@foreach ($clients as $client)<option value="{{ $client->id }}">{{ $client->name }}</option>@endforeach</select></label>
            <label class="block text-sm font-semibold text-gray-700">Entreprise<select wire:model="company_id" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"><option value="">Choisir</option>@foreach ($companies as $company)<option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach</select></label>
            <label class="block text-sm font-semibold text-gray-700">Date facture<input wire:model="invoice_date" type="date" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Echeance<input wire:model="due_date" type="date" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Statut<select wire:model="status" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">@foreach ($statuses as $status)<option value="{{ $status->value }}">{{ $status->label() }}</option>@endforeach</select></label>
            <label class="block text-sm font-semibold text-gray-700">Mois<input wire:model="month" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2">Notes<input wire:model="notes" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
        </div>
    </section>

    <section class="panel panel-padding">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-50 text-gray-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01"/></svg>
                </span>
                <h2 class="font-semibold text-gray-800">Lignes de facture</h2>
            </div>
            <button type="button" wire:click="addItem" class="inline-flex w-full items-center justify-center rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 sm:w-auto">Ajouter</button>
        </div>
        <div class="space-y-3">
            @foreach ($items as $index => $item)
                <div wire:key="invoice-item-{{ $index }}" class="grid gap-3 rounded-xl border border-gray-100 bg-gray-50 p-3 sm:grid-cols-2 xl:grid-cols-[1fr_120px_160px_90px]">
                    <input wire:model.live="items.{{ $index }}.designation" placeholder="Designation" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">
                    <input wire:model.live="items.{{ $index }}.days" type="number" min="1" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">
                    <input wire:model.live="items.{{ $index }}.unit_price" type="number" step="0.01" min="0" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">
                    <button type="button" wire:click="removeItem({{ $index }})" class="rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-100 sm:col-span-2 xl:col-span-1">Retirer</button>
                </div>
            @endforeach
        </div>
    </section>

    @if ($errors->any()) <div class="rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700 shadow-sm">{{ $errors->first() }}</div> @endif
    <div class="form-actions"><a href="{{ route('invoices.index') }}" wire:navigate class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Annuler</a><button class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-700">Enregistrer</button></div>
</form>
