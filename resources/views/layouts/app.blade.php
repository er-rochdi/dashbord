<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? trim($__env->yieldContent('title', 'Dashboard')) }} - Facturation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="antialiased">
<div
    x-data="{ sidebarCollapsed: JSON.parse(localStorage.getItem('sidebarCollapsed') ?? 'false') }"
    x-effect="localStorage.setItem('sidebarCollapsed', JSON.stringify(sidebarCollapsed))"
    class="flex min-h-screen bg-gray-50 md:h-screen md:overflow-hidden"
>
    <aside class="hidden shrink-0 flex-col overflow-y-auto border-r border-gray-100 bg-white transition-all duration-200 md:flex" :class="sidebarCollapsed ? 'w-20' : 'w-60'">
        <div class="flex items-center justify-between py-4" :class="sidebarCollapsed ? 'px-2' : 'px-5'">
            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5" :class="sidebarCollapsed ? 'min-w-0' : ''">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-green-600 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 008 20C19 20 22 3 22 3c-1 2-8 2-8 2H3c7 0 12 5 12 5z"/>
                    </svg>
                </span>
                <span x-show="!sidebarCollapsed" x-cloak class="font-semibold text-gray-900">Facturation</span>
            </a>
            <button
                type="button"
                x-on:click="sidebarCollapsed = !sidebarCollapsed"
                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600"
                :title="sidebarCollapsed ? 'Ouvrir la sidebar' : 'Fermer la sidebar'"
            >
                <svg class="h-3.5 w-3.5 transition-transform duration-200" :class="sidebarCollapsed ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        @php
            $mainLinks = [
                ['route' => 'dashboard', 'label' => 'Dashboard', 'count' => null, 'icon' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>'],
                ['route' => 'clients.index', 'label' => 'Clients', 'count' => null, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 11a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'],
                ['route' => 'companies.index', 'label' => 'Entreprises', 'count' => null, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a2 2 0 012-2h7a2 2 0 012 2v16m-8-9h2m-2 4h2m6 5v-8a2 2 0 012-2h1"/>'],
                ['route' => 'invoices.index', 'label' => 'Factures', 'count' => null, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
                ['route' => 'deponses.index', 'label' => 'Depenses', 'count' => null, 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v-1m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
            ];
        @endphp

        <nav class="flex-1 overflow-y-auto px-3 pb-4 pt-1">
            <p x-show="!sidebarCollapsed" x-cloak class="mb-1.5 mt-3 px-2 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Main Menu</p>
            <ul class="space-y-0.5">
                @foreach ($mainLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" wire:navigate
                           class="flex items-center gap-3 rounded-xl py-2.5 text-sm transition-colors {{ request()->routeIs($link['route']) ? 'bg-green-50 font-semibold text-green-700' : 'font-medium text-gray-500 hover:bg-gray-50 hover:text-gray-700' }}"
                           :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3'"
                           title="{{ $link['label'] }}">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">{!! $link['icon'] !!}</svg>
                            <span x-show="!sidebarCollapsed" x-cloak>{{ $link['label'] }}</span>
                            @if ($link['count'])
                                <span x-show="!sidebarCollapsed" x-cloak class="ml-auto rounded-full bg-gray-100 px-2 py-0.5 text-[11px] font-semibold text-gray-500">{{ $link['count'] }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>

            <p x-show="!sidebarCollapsed" x-cloak class="mb-1.5 mt-5 px-2 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Actions</p>
            <ul class="space-y-0.5">
                <li>
                    <a href="{{ route('invoices.create') }}" wire:navigate class="flex items-center gap-3 rounded-xl py-2.5 text-sm font-medium text-gray-500 transition-colors hover:bg-gray-50 hover:text-gray-700" :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3'" title="Nouvelle facture">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        <span x-show="!sidebarCollapsed" x-cloak>Nouvelle facture</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('deponses.create') }}" wire:navigate class="flex items-center gap-3 rounded-xl py-2.5 text-sm font-medium text-gray-500 transition-colors hover:bg-gray-50 hover:text-gray-700" :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3'" title="Nouvelle depense">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2"/></svg>
                        <span x-show="!sidebarCollapsed" x-cloak>Nouvelle depense</span>
                    </a>
                </li>
            </ul>

            <p x-show="!sidebarCollapsed" x-cloak class="mb-1.5 mt-5 px-2 text-[10px] font-semibold uppercase tracking-widest text-gray-400">General</p>
            <ul class="space-y-0.5">
                @auth
                    <li>
                        <a href="{{ route('profile.edit') }}" wire:navigate class="flex items-center gap-3 rounded-xl py-2.5 text-sm transition-colors {{ request()->routeIs('profile.edit') ? 'bg-green-50 font-semibold text-green-700' : 'font-medium text-gray-500 hover:bg-gray-50 hover:text-gray-700' }}" :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3'" title="Modifier profil">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span x-show="!sidebarCollapsed" x-cloak>Modifier profil</span>
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-xl py-2.5 text-sm font-medium text-gray-500 transition-colors hover:bg-gray-50 hover:text-gray-700" :class="sidebarCollapsed ? 'justify-center px-0' : 'px-3'" title="Se deconnecter">
                                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span x-show="!sidebarCollapsed" x-cloak>Se deconnecter</span>
                            </button>
                        </form>
                    </li>
                @endauth
            </ul>
        </nav>

        <div x-show="!sidebarCollapsed" x-cloak class="m-3 rounded-2xl bg-green-900 p-4">
            <p class="text-sm font-bold text-white">Facturation</p>
            <p class="mt-1 text-[11px] leading-relaxed text-green-300">Clients, factures et depenses au meme endroit.</p>
            <a href="{{ route('invoices.create') }}" wire:navigate class="mt-3 flex w-full items-center justify-center gap-1.5 rounded-xl bg-white py-2 text-xs font-semibold text-green-900 transition-colors hover:bg-green-50">
                Creer une facture
            </a>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
        <header class="flex shrink-0 items-center justify-between gap-3 border-b border-gray-100 bg-white px-4 py-3 sm:px-6">
            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2 md:hidden">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-green-600 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22l1-2.3A4.49 4.49 0 008 20C19 20 22 3 22 3c-1 2-8 2-8 2H3c7 0 12 5 12 5z"/>
                    </svg>
                </span>
                <span class="font-semibold text-gray-900">Facturation</span>
            </a>
            <label class="hidden w-72 items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 transition-all focus-within:border-green-400 focus-within:ring-2 focus-within:ring-green-100 md:flex">
                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="search" placeholder="Search" class="flex-1 bg-transparent text-sm text-gray-600 placeholder-gray-400 outline-none">
                <kbd class="rounded border border-gray-200 bg-white px-1.5 py-0.5 font-mono text-[10px] text-gray-400">/</kbd>
            </label>

            <div class="flex items-center gap-1">
                <a href="{{ route('invoices.create') }}" wire:navigate class="hidden items-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-gray-800 sm:flex">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Facture
                </a>
                @auth
                    <a href="{{ route('profile.edit') }}" wire:navigate class="ml-1 flex items-center gap-2" title="Modifier profil">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-green-600 text-sm font-semibold text-white">{{ \Illuminate\Support\Str::of(auth()->user()->name)->substr(0, 2)->upper() }}</span>
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                @endauth
            </div>
        </header>

        <main class="flex-1 overflow-y-auto bg-gray-50 px-4 py-5 pb-24 sm:px-6 md:pb-6">
            @if (isset($slot))
                {{ $slot }}
            @else
                @yield('content')
            @endif
        </main>
    </div>

    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-gray-100 bg-white/95 px-2 py-2 shadow-lg backdrop-blur md:hidden">
        <div class="grid grid-cols-5 gap-1">
            @foreach ($mainLinks as $link)
                <a href="{{ route($link['route']) }}" wire:navigate
                   class="flex flex-col items-center gap-1 rounded-xl px-1 py-2 text-[10px] font-semibold transition-colors {{ request()->routeIs($link['route']) ? 'bg-green-50 text-green-700' : 'text-gray-500 hover:bg-gray-50' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">{!! $link['icon'] !!}</svg>
                    <span class="max-w-full truncate">{{ $link['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>
</div>
@livewireScripts
</body>
</html>
