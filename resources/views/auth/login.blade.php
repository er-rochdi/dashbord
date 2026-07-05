<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Facturation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-900">
<main class="grid min-h-screen place-items-center px-4">
    <form method="POST" action="{{ route('login') }}" class="w-full max-w-md rounded-lg bg-white p-8 shadow-2xl">
        @csrf
        <div class="mb-8">
            <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-lg bg-emerald-600 text-lg font-bold text-white">F</div>
            <h1 class="text-2xl font-bold">Connexion</h1>
            <p class="mt-1 text-sm text-slate-500">Accedez a votre espace de facturation.</p>
        </div>
        <label class="block text-sm font-medium">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
        @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror

        <label class="mt-4 block text-sm font-medium">Mot de passe</label>
        <input name="password" type="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

        <label class="mt-4 flex items-center gap-2 text-sm text-slate-600">
            <input name="remember" type="checkbox" class="rounded border-slate-300 text-emerald-600">
            Se souvenir de moi
        </label>

        <button class="mt-6 w-full rounded-lg bg-emerald-600 px-4 py-2.5 font-semibold text-white hover:bg-emerald-700">Se connecter</button>
    </form>
</main>
</body>
</html>
