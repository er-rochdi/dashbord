<form wire:submit="save" class="mx-auto max-w-5xl space-y-4 sm:space-y-5">
    <div>
        <h1 class="page-title">{{ $deponse ? 'Modifier depense' : 'Nouvelle depense' }}</h1>
        <p class="mt-0.5 text-sm text-gray-500">Montant, categorie, paiement et rattachement entreprise.</p>
    </div>

    <section class="panel panel-padding">
        <div class="grid gap-4 md:grid-cols-2">
            <label class="block text-sm font-semibold text-gray-700">Entreprise<select wire:model="company_id" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"><option value="">Aucune</option>@foreach ($companies as $company)<option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach</select></label>
            <label class="block text-sm font-semibold text-gray-700">Categorie<select wire:model="category" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">@foreach ($categories as $category)<option value="{{ $category->value }}">{{ $category->label() }}</option>@endforeach</select></label>
            <label class="block text-sm font-semibold text-gray-700">Description<input wire:model="description" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Montant<input wire:model="amount" type="number" step="0.01" min="0" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Date<input wire:model="date" type="date" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Paiement<select wire:model="payment_method" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">@foreach ($paymentMethods as $method)<option value="{{ $method->value }}">{{ $method->label() }}</option>@endforeach</select></label>
            <label class="block text-sm font-semibold text-gray-700">Reference<input wire:model="reference" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Notes<input wire:model="notes" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
        </div>
    </section>

    @if ($errors->any()) <div class="rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700 shadow-sm">{{ $errors->first() }}</div> @endif
    <div class="form-actions"><a href="{{ route('deponses.index') }}" wire:navigate class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Annuler</a><button class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-700">Enregistrer</button></div>
</form>
