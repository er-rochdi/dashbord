<form wire:submit="save" class="mx-auto max-w-4xl space-y-4 sm:space-y-5">
    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
        <div>
            <h1 class="page-title">Modifier profil</h1>
            <p class="mt-0.5 text-sm text-gray-500">Nom, email et mot de passe du compte connecte.</p>
        </div>

        <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex w-full items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 sm:w-auto">
            Retour
        </a>
    </div>

    @if ($saved)
        <div class="rounded-2xl bg-green-50 p-4 text-sm font-semibold text-green-700 shadow-sm">
            Profil mis a jour avec succes.
        </div>
    @endif

    <section class="panel panel-padding">
        <div class="mb-5 flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50 text-green-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </span>
            <h2 class="font-semibold text-gray-800">Informations personnelles</h2>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <label class="block text-sm font-semibold text-gray-700">
                Nom
                <input wire:model="name" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">
                @error('name') <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span> @enderror
            </label>

            <label class="block text-sm font-semibold text-gray-700">
                Email
                <input wire:model="email" type="email" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">
                @error('email') <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span> @enderror
            </label>
        </div>
    </section>

    <section class="panel panel-padding">
        <div class="mb-5 flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-50 text-gray-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5 9 6.343 9 8s1.343 3 3 3zM5 22a7 7 0 0114 0M16 11h1a2 2 0 012 2v4a2 2 0 01-2 2H7a2 2 0 01-2-2v-4a2 2 0 012-2h1"/>
                </svg>
            </span>
            <h2 class="font-semibold text-gray-800">Changer le mot de passe</h2>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <label class="block text-sm font-semibold text-gray-700">
                Mot de passe actuel
                <input wire:model="current_password" type="password" autocomplete="current-password" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">
                @error('current_password') <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span> @enderror
            </label>

            <label class="block text-sm font-semibold text-gray-700">
                Nouveau mot de passe
                <input wire:model="password" type="password" autocomplete="new-password" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">
                @error('password') <span class="mt-1 block text-xs font-medium text-red-600">{{ $message }}</span> @enderror
            </label>

            <label class="block text-sm font-semibold text-gray-700">
                Confirmation
                <input wire:model="password_confirmation" type="password" autocomplete="new-password" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm outline-none focus:border-green-400 focus:ring-2 focus:ring-green-100">
            </label>
        </div>
    </section>

    <div class="form-actions">
        <a href="{{ route('dashboard') }}" wire:navigate class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">Annuler</a>
        <button class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-700">Enregistrer</button>
    </div>
</form>
