<?php

use App\Services\PmScheduler;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('pm:generate', function () {
    $r = PmScheduler::run();
    $this->info("Jadwal baru: {$r['created']}, terlewat: {$r['overdue']}, pengingat H-7: {$r['reminded']}");
})->purpose('Membuat jadwal perawatan preventif dan mengirim pengingat');

Schedule::command('pm:generate')->dailyAt('06:00');

Artisan::command('app:setup', function () {
    $this->call('migrate', ['--force' => true]);
    if (\App\Models\User::count() === 0) {
        $this->info('Membuat data simulasi ...');
        $this->call('db:seed', ['--force' => true]);
    }
})->purpose('Menyiapkan database lokal: migrasi dan data simulasi bila masih kosong');
