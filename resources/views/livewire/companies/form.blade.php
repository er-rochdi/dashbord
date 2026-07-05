<form wire:submit="save" class="mx-auto max-w-6xl space-y-4 sm:space-y-5">
    <div>
        <h1 class="page-title">{{ $company ? 'Modifier entreprise' : 'Nouvelle entreprise' }}</h1>
        <p class="mt-0.5 text-sm text-gray-500">Coordonnees, logo et informations legales marocaines.</p>
    </div>

    <section class="panel panel-padding">
        <div class="mb-5 flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50 text-green-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a2 2 0 012-2h7a2 2 0 012 2v16"/></svg>
            </span>
            <h2 class="font-semibold text-gray-800">Informations entreprise</h2>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <label class="block text-sm font-semibold text-gray-700">Nom<input wire:model="name" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Type<select wire:model="type" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">@foreach ($types as $type)<option value="{{ $type->value }}">{{ $type->label() }}</option>@endforeach</select></label>
            <label class="block text-sm font-semibold text-gray-700">Logo<input wire:model="logoUpload" type="file" class="mt-1 w-full rounded-xl border border-dashed border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-500 file:mr-3 file:rounded-lg file:border-0 file:bg-green-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-green-700"></label>
            <label class="block text-sm font-semibold text-gray-700">Email<input wire:model="email" type="email" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Telephone<input wire:model="phone" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Site web<input wire:model="website" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
        </div>
    </section>

    <section class="panel panel-padding">
        <div class="mb-5 flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-50 text-gray-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
            </span>
            <h2 class="font-semibold text-gray-800">Identifiants legaux</h2>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <label class="block text-sm font-semibold text-gray-700">ICE<input wire:model="ice" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">IF<input wire:model="if" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">RC<input wire:model="rc" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Patente<input wire:model="patente" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">CNIE<input wire:model="cnie" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2 xl:col-span-3">Adresse<input wire:model="address" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
        </div>
    </section>

    @if ($errors->any()) <div class="rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700 shadow-sm">{{ $errors->first() }}</div> @endif
    <div class="form-actions"><a href="{{ route('companies.index') }}" wire:navigate class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Annuler</a><button class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-700">Enregistrer</button></div>
</form>
