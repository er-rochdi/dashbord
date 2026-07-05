<form wire:submit="save" class="mx-auto max-w-4xl space-y-4 sm:space-y-5">
    <div>
        <h1 class="page-title">{{ $client ? 'Modifier client' : 'Nouveau client' }}</h1>
        <p class="mt-0.5 text-sm text-gray-500">Informations de contact et identification client.</p>
    </div>

    <section class="panel panel-padding">
        <div class="grid gap-4 md:grid-cols-2">
            <label class="block text-sm font-semibold text-gray-700">Nom<input wire:model="name" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Email<input wire:model="email" type="email" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Telephone<input wire:model="phone" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">ICE<input wire:model="ice" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
            <label class="block text-sm font-semibold text-gray-700">Type<select wire:model="type" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">@foreach ($types as $type)<option value="{{ $type->value }}">{{ $type->label() }}</option>@endforeach</select></label>
            <label class="block text-sm font-semibold text-gray-700 md:col-span-2">Adresse<input wire:model="address" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100"></label>
        </div>
    </section>

    @if ($errors->any()) <div class="rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700 shadow-sm">{{ $errors->first() }}</div> @endif
    <div class="form-actions"><a href="{{ route('clients.index') }}" wire:navigate class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Annuler</a><button class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-700">Enregistrer</button></div>
</form>
