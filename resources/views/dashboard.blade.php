@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mx-auto max-w-7xl space-y-5">

    {{-- Page Header --}}
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Welcome back Sajibur Rahman</h1>
            <p class="mt-0.5 text-sm text-gray-500">Monitor and control what happens with your money today for financial health.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Sun, 12 June 2026
            </div>
            <button class="flex items-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-gray-800">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                Export
            </button>
        </div>
    </div>

    {{-- ── TOP SECTION: Account Balance + Stats + Chart ── --}}
    <div class="grid grid-cols-5 gap-5">

        {{-- Account Balance + Wallet (left, 2 cols) --}}
        <div class="col-span-2 flex flex-col gap-0 rounded-2xl bg-white p-5 shadow-sm">

            {{-- Card header --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50">
                        <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </span>
                    <span class="font-semibold text-gray-700">Account Balance</span>
                </div>
                <button class="flex items-center gap-1.5 rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-medium text-gray-600 transition-colors hover:bg-gray-50">
                    🇺🇸 USD
                    <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>

            {{-- Balance --}}
            <div class="mt-4">
                <p class="text-3xl font-bold text-gray-900">$35,340.89</p>
                <p class="mt-1 text-sm">
                    <span class="font-semibold text-green-600">+3.2% ↑</span>
                    <span class="ml-1 text-gray-400">from last month</span>
                </p>
            </div>

            {{-- Buttons --}}
            <div class="mt-5 flex gap-3">
                <button class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-green-600 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-green-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4"/>
                    </svg>
                    Send Money
                </button>
                <button class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-200 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Request Money
                </button>
            </div>

            {{-- My Wallet --}}
            <div class="mt-5">
                <div class="mb-3 flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-800">My Wallet</p>
                    <button class="flex items-center gap-1 text-xs font-semibold text-green-600 transition-colors hover:text-green-700">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add New
                    </button>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    @php
                        $wallets = [
                            ['flag' => '🇺🇸', 'code' => 'USD', 'balance' => '$22,678.00', 'status' => 'Active', 'active' => true],
                            ['flag' => '🇪🇺', 'code' => 'EUR', 'balance' => '€18,345.00', 'status' => 'Active', 'active' => true],
                            ['flag' => '🇧🇩', 'code' => 'BDT', 'balance' => '৳1,22,678.00', 'status' => 'Active', 'active' => true],
                            ['flag' => '🇬🇧', 'code' => 'GBP', 'balance' => '£15,000.00', 'status' => 'Inactive', 'active' => false],
                        ];
                    @endphp
                    @foreach ($wallets as $wallet)
                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                <span class="text-base leading-none">{{ $wallet['flag'] }}</span>
                                <span class="text-xs font-semibold text-gray-700">{{ $wallet['code'] }}</span>
                            </div>
                            <button class="text-gray-400 transition-colors hover:text-gray-600">
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/>
                                </svg>
                            </button>
                        </div>
                        <p class="mt-2 text-sm font-bold text-gray-900">{{ $wallet['balance'] }}</p>
                        <p class="mt-0.5 text-[11px] font-medium {{ $wallet['active'] ? 'text-green-500' : 'text-red-400' }}">{{ $wallet['status'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right: Stat cards + Chart (3 cols) --}}
        <div class="col-span-3 flex flex-col gap-5">

            {{-- Stat cards --}}
            <div class="grid grid-cols-2 gap-5">

                {{-- Total Expenses --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-50">
                                <svg class="h-5 w-5 text-orange-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <span class="text-sm font-semibold text-gray-700">Total Expenses</span>
                        </div>
                        <button class="text-gray-400 transition-colors hover:text-gray-600">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/>
                            </svg>
                        </button>
                    </div>
                    <p class="mt-4 text-2xl font-bold text-gray-900">$9,845.20</p>
                    <p class="mt-1 text-sm">
                        <span class="font-semibold text-red-500">-2.1% ↓</span>
                        <span class="ml-1 text-gray-400">from last month</span>
                    </p>
                </div>

                {{-- Total Savings --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-50">
                                <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </span>
                            <span class="text-sm font-semibold text-gray-700">Total Savings</span>
                        </div>
                        <button class="text-gray-400 transition-colors hover:text-gray-600">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/>
                            </svg>
                        </button>
                    </div>
                    <p class="mt-4 text-2xl font-bold text-gray-900">$18,420.75</p>
                    <p class="mt-1 text-sm">
                        <span class="font-semibold text-green-600">+4.5% ↑</span>
                        <span class="ml-1 text-gray-400">from last month</span>
                    </p>
                </div>
            </div>

            {{-- Overview Chart --}}
            <div class="flex-1 rounded-2xl bg-white p-5 shadow-sm">
                <div class="mb-5 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                        </svg>
                        <span class="font-semibold text-gray-800">Overview</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-1.5">
                            <span class="inline-block h-2.5 w-2.5 rounded-sm bg-green-600"></span>
                            <span class="text-xs text-gray-500">Earnings</span>
                        </div>
                        <button class="flex items-center gap-1 rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-medium text-gray-600 transition-colors hover:bg-gray-50">
                            This Year
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <button class="text-gray-400 transition-colors hover:text-gray-600">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Chart --}}
                <div class="flex gap-3">
                    {{-- Y-axis labels --}}
                    <div class="flex w-8 shrink-0 flex-col justify-between pb-5 text-right text-[10px] text-gray-400" style="height: 130px">
                        <span>$40k</span>
                        <span>$30k</span>
                        <span>$20k</span>
                        <span>$10k</span>
                        <span>$0k</span>
                    </div>

                    {{-- Bars --}}
                    <div class="flex flex-1 flex-col">
                        @php
                            $bars = [
                                ['month' => 'Jan', 'pct' => 50,  'active' => false],
                                ['month' => 'Feb', 'pct' => 55,  'active' => false],
                                ['month' => 'Mar', 'pct' => 75,  'active' => false],
                                ['month' => 'Apr', 'pct' => 70,  'active' => false],
                                ['month' => 'May', 'pct' => 63,  'active' => false],
                                ['month' => 'Jun', 'pct' => 58,  'active' => false],
                                ['month' => 'Jul', 'pct' => 20,  'active' => false],
                                ['month' => 'Aug', 'pct' => 100, 'active' => true],
                                ['month' => 'Sep', 'pct' => 70,  'active' => false],
                                ['month' => 'Oct', 'pct' => 45,  'active' => false],
                                ['month' => 'Nov', 'pct' => 55,  'active' => false],
                                ['month' => 'Dec', 'pct' => 38,  'active' => false],
                            ];
                            $chartHeight = 110;
                        @endphp
                        <div class="relative flex items-end gap-1.5" style="height: {{ $chartHeight }}px">
                            @foreach ($bars as $bar)
                            <div class="relative flex-1" style="height: {{ round($bar['pct'] * $chartHeight / 100) }}px">
                                @if ($bar['active'])
                                <div class="absolute -top-10 left-1/2 z-10 -translate-x-1/2 whitespace-nowrap rounded-lg bg-gray-900 px-2 py-1.5 text-center shadow-lg">
                                    <p class="text-[9px] font-medium text-gray-400">Earnings</p>
                                    <p class="text-[10px] font-bold text-white">$84,849.93</p>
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
                            @foreach ($bars as $bar)
                            <span class="flex-1 text-center text-[10px] {{ $bar['active'] ? 'font-bold text-gray-800' : 'text-gray-400' }}">{{ $bar['month'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── BOTTOM SECTION: Savings Plan + Recent Transactions ── --}}
    <div class="grid grid-cols-5 gap-5">

        {{-- My Savings Plan --}}
        <div class="col-span-2 rounded-2xl bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-50">
                        <svg class="h-5 w-5 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </span>
                    <span class="font-semibold text-gray-800">My Savings Plan</span>
                </div>
                <button class="text-gray-400 transition-colors hover:text-gray-600">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/>
                    </svg>
                </button>
            </div>

            @php
                $plans = [
                    ['label' => 'Investment Goal', 'pct' => 62, 'current' => '$15,600', 'target' => '$25,000', 'bar' => 'bg-green-500', 'icon_bg' => 'bg-green-100', 'icon_color' => 'text-green-600'],
                    ['label' => 'Emergency Fund',  'pct' => 45, 'current' => '$4,500',  'target' => '$10,000', 'bar' => 'bg-orange-400', 'icon_bg' => 'bg-orange-100', 'icon_color' => 'text-orange-500'],
                ];
            @endphp
            <div class="space-y-4">
                @foreach ($plans as $plan)
                <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                    <div class="mb-3 flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $plan['icon_bg'] }} {{ $plan['icon_color'] }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </span>
                        <p class="flex-1 text-sm font-semibold text-gray-800">{{ $plan['label'] }}</p>
                        <span class="text-sm font-bold text-gray-900">{{ $plan['pct'] }}%</span>
                    </div>
                    <div class="mb-1.5 flex items-center justify-between text-xs text-gray-500">
                        <span>{{ $plan['current'] }}</span>
                        <span class="text-gray-400">/ {{ $plan['target'] }}</span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-gray-200">
                        <div class="h-1.5 rounded-full {{ $plan['bar'] }}" style="width: {{ $plan['pct'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Transactions --}}
        <div class="col-span-3 rounded-2xl bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4"/>
                    </svg>
                    <span class="font-semibold text-gray-800">Recent Transaction</span>
                </div>
                <button class="flex items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition-colors hover:bg-gray-50">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter
                </button>
            </div>

            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="pb-2 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Activity</th>
                        <th class="pb-2 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Date</th>
                        <th class="pb-2 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Price</th>
                        <th class="pb-2 text-left text-[11px] font-semibold uppercase tracking-wider text-gray-400">Status</th>
                        <th class="pb-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @php
                        $transactions = [
                            ['initial' => 'M', 'color' => 'bg-blue-500',   'name' => 'Mobile App Purchase', 'date' => 'Wed, 12 Jun 2026', 'price' => '$806.50',   'status' => 'Success'],
                            ['initial' => 'A', 'color' => 'bg-red-500',    'name' => 'Software License',    'date' => 'Tue, 11 Jun 2026', 'price' => '$102.99',   'status' => 'Success'],
                            ['initial' => 'G', 'color' => 'bg-yellow-500', 'name' => 'Grocery Purchase',    'date' => 'Sun, 09 Jun 2026', 'price' => '$2,500.00', 'status' => 'Success'],
                        ];
                    @endphp
                    @foreach ($transactions as $tx)
                    <tr class="transition-colors hover:bg-gray-50">
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $tx['color'] }} text-xs font-bold text-white">{{ $tx['initial'] }}</span>
                                <span class="text-sm font-medium text-gray-800">{{ $tx['name'] }}</span>
                            </div>
                        </td>
                        <td class="whitespace-nowrap py-3 pr-4 text-sm text-gray-500">{{ $tx['date'] }}</td>
                        <td class="whitespace-nowrap py-3 pr-4 text-sm font-semibold text-gray-900">{{ $tx['price'] }}</td>
                        <td class="py-3 pr-4">
                            <span class="flex items-center gap-1.5 text-sm font-medium text-green-600">
                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                {{ $tx['status'] }}
                            </span>
                        </td>
                        <td class="py-3">
                            <button class="text-gray-400 transition-colors hover:text-gray-600">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
