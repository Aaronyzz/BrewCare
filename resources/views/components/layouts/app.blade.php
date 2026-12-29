<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'BrewCare' }} · BrewCare</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('vendor/chart.umd.min.js') }}" defer></script>
</head>
<body class="bg-sand-50 text-espresso-900 antialiased">
@php
    $u = auth()->user();
    $unread = $u->appNotifications()->whereNull('read_at')->count();
    $nav = [
        ['Dashboard', 'dashboard', ['admin','manajer','teknisi','pelanggan'], 'dashboard'],
        ['Tiket servis', 'tickets.index', ['admin','manajer','teknisi','pelanggan'], 'tickets.*'],
        ['Jadwal preventif', 'schedules.index', ['admin'], 'schedules.*'],
        ['Mesin', 'machines.index', ['admin','manajer','pelanggan'], 'machines.*'],
        ['Pelanggan', 'customers.index', ['admin'], 'customers.*'],
        ['Tipe mesin', 'machine-types.index', ['admin'], 'machine-types.*'],
        ['Suku cadang', 'spare-parts.index', ['admin'], 'spare-parts.*'],
        ['Laporan', 'reports.index', ['admin','manajer'], 'reports.*'],
        ['Pengguna', 'users.index', ['admin'], 'users.*'],
    ];
@endphp
<div class="min-h-screen flex">
    <aside class="w-60 shrink-0 bg-espresso-900 text-sand-100 flex flex-col">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 h-16 border-b border-white/10">
            <img src="{{ asset('favicon.svg') }}" class="w-8 h-8" alt="">
            <div>
                <div class="font-display text-lg font-bold leading-none text-white">BrewCare</div>
                <div class="text-[11px] text-sand-300 mt-1">Pemeliharaan mesin kopi</div>
            </div>
        </a>
        <nav class="flex-1 px-3 py-4 space-y-1">
            @foreach ($nav as [$label, $route, $roles, $pattern])
                @if ($u->hasRole(...$roles))
                    <a href="{{ route($route) }}"
                       class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs($pattern) ? 'bg-caramel-600 text-white font-semibold' : 'text-sand-200 hover:bg-white/10' }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <div class="px-6 py-4 border-t border-white/10 text-xs text-sand-300">
            <div class="text-sm text-white font-semibold">{{ $u->name }}</div>
            <div>{{ $u->roleLabel() }}{{ $u->customer ? ' · '.$u->customer->name : '' }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf
                <button class="text-sand-200 hover:text-white underline">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="h-16 bg-white border-b border-sand-200 flex items-center justify-between px-8">
            <h1 class="font-display text-xl font-bold">{{ $title ?? '' }}</h1>
            <div class="flex items-center gap-4">
                {{ $actions ?? '' }}
                <a href="{{ route('notifications.index') }}" class="relative inline-flex items-center gap-2 text-sm text-espresso-700 hover:text-caramel-700" title="Notifikasi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/></svg>
                    @if ($unread)
                        <span class="absolute -top-2 -right-2 bg-caramel-600 text-white text-[10px] font-bold rounded-full min-w-[18px] h-[18px] px-1 flex items-center justify-center">{{ $unread }}</span>
                    @endif
                </a>
            </div>
        </header>

        <main class="flex-1 p-8">
            @if (session('ok'))
                <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">{{ session('ok') }}</div>
            @endif
            @if (session('err'))
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">{{ session('err') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    <div class="font-semibold mb-1">Periksa kembali isian berikut:</div>
                    <ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
