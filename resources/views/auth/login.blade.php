<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · BrewCare</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-espresso-900 flex items-center justify-center p-6">
<div class="w-full max-w-4xl grid md:grid-cols-2 rounded-2xl overflow-hidden shadow-2xl">
    <div class="bg-caramel-600 text-white p-10 flex flex-col justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('favicon.svg') }}" class="w-10 h-10" alt="">
            <span class="font-display text-2xl font-bold">BrewCare</span>
        </div>
        <div>
            <h1 class="font-display text-3xl font-bold leading-tight">Sistem informasi pemeliharaan mesin kopi</h1>
            <p class="mt-3 text-sand-100">Tiket servis, jadwal perawatan preventif, laporan teknisi, dan dashboard kinerja dalam satu tempat.</p>
        </div>
        <p class="text-xs text-sand-200">Capstone Project · Kelompok Potong Lembu · UIB</p>
    </div>
    <div class="bg-white p-10">
        <h2 class="font-display text-2xl font-bold">Masuk</h2>
        <p class="text-sm text-espresso-500 mt-1">Gunakan akun sesuai peran Anda.</p>
        <form method="POST" action="{{ url('/login') }}" class="mt-6 space-y-4">
            @csrf
            <x-field label="Email" name="email" type="email" required autofocus />
            <x-field label="Kata sandi" name="password" type="password" required />
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded"> Ingat saya</label>
            <button class="btn-primary w-full">Masuk</button>
        </form>
        <div class="mt-8 rounded-lg bg-sand-50 border border-sand-200 p-4 text-xs text-espresso-700">
            <div class="font-semibold mb-2">Akun demo (kata sandi: <code>password</code>)</div>
            <table class="w-full">
                <tr><td class="py-0.5">Admin</td><td>admin@brewcare.test</td></tr>
                <tr><td class="py-0.5">Manajer</td><td>manajer@brewcare.test</td></tr>
                <tr><td class="py-0.5">Teknisi</td><td>teknisi1@brewcare.test</td></tr>
                <tr><td class="py-0.5">Pelanggan</td><td>pelanggan1@brewcare.test</td></tr>
            </table>
        </div>
    </div>
</div>
</body>
</html>
