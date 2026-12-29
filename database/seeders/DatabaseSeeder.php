<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Customer;
use App\Models\Machine;
use App\Models\MachineType;
use App\Models\MaintenanceSchedule;
use App\Models\SparePart;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PmScheduler;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data simulasi: 10 pelanggan fiktif di Batam, 6 tipe mesin, sekitar 30 mesin,
 * dan riwayat servis sekitar 14 bulan terakhir. Semua angka dibangkitkan acak
 * dengan seed tetap supaya hasilnya sama setiap kali dijalankan.
 */
class DatabaseSeeder extends Seeder
{
    private array $techs = [];

    private $parts;

    private int $seq = 0;

    public function run(): void
    {
        mt_srand(2026);
        $now = now();

        DB::transaction(function () use ($now) {
            User::create(['name' => 'Admin BrewCare', 'email' => 'admin@brewcare.test', 'password' => 'password', 'role' => 'admin', 'phone' => '0812-7000-0001']);
            User::create(['name' => 'Manajer Operasional', 'email' => 'manajer@brewcare.test', 'password' => 'password', 'role' => 'manajer', 'phone' => '0812-7000-0002']);
            foreach (['Rizky Pratama', 'Dedi Kurniawan', 'Andre Wijaya', 'Fajar Nugroho'] as $i => $n) {
                $this->techs[] = User::create(['name' => $n, 'email' => 'teknisi'.($i + 1).'@brewcare.test', 'password' => 'password', 'role' => 'teknisi', 'phone' => '0813-6000-00'.($i + 10)]);
            }

            $types = collect([
                ['La Marzocco', 'Linea PB', 'espresso', 90, "Bersihkan group head dan shower screen\nGanti gasket group head bila aus\nBackflush dengan deterjen mesin\nCek tekanan pompa (9 bar)\nCek suhu boiler\nBersihkan dan cek steam wand\nCek kebocoran pada fitting dan selang"],
                ['Rancilio', 'Classe 7', 'espresso', 90, "Bersihkan group head dan shower screen\nGanti gasket group head bila aus\nBackflush dengan deterjen mesin\nCek tekanan pompa (9 bar)\nCek elemen pemanas\nBersihkan steam wand"],
                ['Nuova Simonelli', 'Appia Life', 'espresso', 120, "Bersihkan group head\nBackflush\nCek tekanan pompa\nDescaling boiler\nCek water softener"],
                ['Mazzer', 'Super Jolly', 'grinder', 180, "Bersihkan burr dan chamber\nCek keausan burr\nKalibrasi ukuran gilingan\nCek motor dan kabel"],
                ['Mahlkönig', 'E65S', 'grinder', 180, "Bersihkan burr dan chamber\nCek keausan burr\nKalibrasi dosis\nCek motor"],
                ['Bunn', 'ICB Twin', 'brewer', 120, "Descaling tangki\nBersihkan spray head\nCek suhu air seduh\nCek katup dan selang"],
            ])->map(fn ($t) => MachineType::create(['brand' => $t[0], 'model' => $t[1], 'category' => $t[2], 'pm_interval_days' => $t[3], 'checklist' => $t[4]]));

            $this->parts = collect([
                ['GSK-58', 'Gasket group head 58 mm', 45000, 60],
                ['SCR-58', 'Shower screen 58 mm', 85000, 30],
                ['PMP-VIB', 'Pompa rotary', 1850000, 6],
                ['HTR-2K', 'Elemen pemanas 2000 W', 950000, 8],
                ['PST-01', 'Pressurestat', 650000, 10],
                ['STM-TIP', 'Ujung steam wand', 120000, 20],
                ['BRR-64', 'Burr set 64 mm', 1250000, 8],
                ['BRR-65', 'Burr set 65 mm', 1450000, 4],
                ['SOL-3W', 'Katup solenoid 3 arah', 420000, 12],
                ['OR-KIT', 'Paket O-ring', 75000, 40],
                ['DSC-1L', 'Cairan descaling 1 L', 95000, 50],
                ['FLT-WS', 'Filter water softener', 380000, 15],
            ])->map(fn ($p) => SparePart::create(['sku' => $p[0], 'name' => $p[1], 'price' => $p[2], 'stock' => $p[3]]))->keyBy('sku');

            $customers = [
                ['Kopi Senja Nagoya', 'Lina Hartono', 'Nagoya'],
                ['Rumah Seduh Batam Centre', 'Budi Santoso', 'Batam Centre'],
                ['Harbour Bay Coffee', 'Steven Tan', 'Harbour Bay'],
                ['Kedai Kopi Sekupang', 'Agus Salim', 'Sekupang'],
                ['Hotel Pelangi Batam', 'Maria Gunawan', 'Nagoya'],
                ['Kopitiam Jodoh', 'Hendra Lim', 'Jodoh'],
                ['Brew & Co. Tiban', 'Sari Wulandari', 'Tiban'],
                ['Kafe Pantai Nongsa', 'Yusuf Rahman', 'Nongsa'],
                ['Kantor Bersama Batam', 'Dewi Lestari', 'Batam Centre'],
                ['Roastery Batu Aji', 'Kevin Halim', 'Batu Aji'],
            ];

            $serial = 1000;
            foreach ($customers as $i => [$name, $contact, $area]) {
                $c = Customer::create([
                    'name' => $name, 'contact_name' => $contact, 'area' => $area,
                    'phone' => '0778-'.(400000 + $i * 1371),
                    'email' => 'kontak'.($i + 1).'@pelanggan.test',
                    'address' => 'Jl. Contoh No. '.($i + 3).', '.$area,
                ]);
                User::create(['name' => $contact, 'email' => 'pelanggan'.($i + 1).'@brewcare.test', 'password' => 'password', 'role' => 'pelanggan', 'customer_id' => $c->id]);

                $espresso = $types->where('category', 'espresso')->values();
                $grinders = $types->where('category', 'grinder')->values();
                $set = [$espresso[mt_rand(0, 2)], $grinders[mt_rand(0, 1)]];
                if (mt_rand(1, 100) <= 50) {
                    $set[] = $espresso[mt_rand(0, 2)];
                }
                if (in_array($i, [4, 8])) {
                    $set[] = $types->firstWhere('category', 'brewer');
                }
                $locations = ['Bar utama', 'Bar belakang', 'Lantai 2', 'Pantry', 'Area outdoor'];
                foreach ($set as $k => $type) {
                    Machine::create([
                        'customer_id' => $c->id,
                        'machine_type_id' => $type->id,
                        'serial_number' => strtoupper(substr($type->brand, 0, 2)).'-'.(++$serial).'-'.mt_rand(10, 99),
                        'install_date' => $install = $now->copy()->subDays(mt_rand(300, 900))->startOfDay(),
                        'warranty_until' => $install->copy()->addYears(mt_rand(1, 2)),
                        'location_note' => $locations[$k] ?? null,
                        'status' => 'aktif',
                    ]);
                }
            }

            $start = $now->copy()->subMonths(14)->startOfMonth();
            foreach (Machine::with('type', 'customer.users')->get() as $m) {
                $this->simulateMachine($m, $start, $now);
            }
        });

        $this->seedOpenTickets();
        $this->renumberTickets();
        PmScheduler::run(notify: false);
        $this->seedNotifications();
    }

    private function simulateMachine(Machine $m, Carbon $start, Carbon $now): void
    {
        $interval = $m->type->pm_interval_days;

        // Perawatan preventif berkala
        $due = $m->install_date->copy()->addDays($interval);
        $lateStreak = 0;
        while ($due->lte($now)) {
            if ($due->lt($start)) {
                $due->addDays($interval);

                continue;
            }
            $schedule = MaintenanceSchedule::create(['machine_id' => $m->id, 'due_date' => $due->toDateString(), 'status' => 'terjadwal']);
            $roll = mt_rand(1, 100);
            if ($roll <= 4 && $due->lt($now->copy()->subDays(14))) {
                $schedule->update(['status' => 'terlewat']);
                $lateStreak++;
            } elseif ($due->gt($now->copy()->subDays(2))) {
                // jadwal yang baru jatuh tempo dibiarkan untuk ditangani admin
            } else {
                $offset = $roll <= 82 ? -mt_rand(0, 4) : mt_rand(1, 9);
                $lateStreak = $offset > 0 ? $lateStreak + 1 : 0;
                $day = $due->copy()->addDays($offset)->setTime(mt_rand(9, 15), mt_rand(0, 59));
                if ($day->gt($now)) {
                    $day = $now->copy()->subHours(3);
                }
                $this->makeTicket($m, 'preventif', $day, $schedule);
            }
            $due->addDays($interval);
        }

        // Kerusakan korektif: rata-rata 1 kerusakan per 110–200 hari
        $meanDays = ['espresso' => 120, 'grinder' => 200, 'brewer' => 170][$m->type->category];
        $t = $start->copy()->max($m->install_date->copy());
        while (true) {
            $gap = (int) round(-log(max(1e-6, mt_rand(1, 10000) / 10000)) * $meanDays);
            $t = $t->copy()->addDays(max(5, $gap))->setTime(mt_rand(7, 20), mt_rand(0, 59));
            if ($t->gt($now)) {
                break;
            }
            $this->makeTicket($m, 'korektif', $t);
        }
    }

    private function makeTicket(Machine $m, string $type, Carbon $reported, ?MaintenanceSchedule $schedule = null): void
    {
        $now = now();
        $cat = $m->type->category;
        $failures = [
            'espresso' => ['tekanan' => 25, 'suhu' => 15, 'bocor' => 25, 'kerak' => 12, 'kelistrikan' => 8, 'steam' => 12, 'lainnya' => 3],
            'grinder' => ['grinder' => 70, 'kelistrikan' => 20, 'lainnya' => 10],
            'brewer' => ['kerak' => 40, 'suhu' => 30, 'bocor' => 20, 'lainnya' => 10],
        ][$cat];
        $problems = [
            'tekanan' => 'Tekanan pompa turun, ekstraksi terlalu cepat.',
            'suhu' => 'Suhu air tidak stabil, rasa espresso asam.',
            'bocor' => 'Air menetes dari group head saat ekstraksi.',
            'kerak' => 'Aliran air lambat, diduga ada kerak di boiler.',
            'grinder' => 'Hasil gilingan tidak rata dan motor terdengar berat.',
            'kelistrikan' => 'Mesin tidak menyala / MCB sering turun.',
            'steam' => 'Steam wand lemah dan tersumbat.',
            'lainnya' => 'Mesin mengeluarkan bunyi tidak normal.',
        ];
        $hours = ['tekanan' => [2, 5], 'suhu' => [1.5, 4], 'bocor' => [1, 3], 'kerak' => [2, 4], 'grinder' => [1, 3.5], 'kelistrikan' => [2, 6], 'steam' => [0.5, 1.5], 'lainnya' => [1, 3]];
        $partsFor = [
            'tekanan' => [['PMP-VIB', 1, 35], ['OR-KIT', 1, 60]],
            'suhu' => [['PST-01', 1, 55], ['HTR-2K', 1, 25]],
            'bocor' => [['GSK-58', 2, 85], ['OR-KIT', 1, 50], ['SOL-3W', 1, 20]],
            'kerak' => [['DSC-1L', 2, 95], ['FLT-WS', 1, 50]],
            'grinder' => [['BRR-64', 1, 45]],
            'kelistrikan' => [['HTR-2K', 1, 40], ['SOL-3W', 1, 25]],
            'steam' => [['STM-TIP', 1, 70], ['OR-KIT', 1, 30]],
            'lainnya' => [['OR-KIT', 1, 40]],
        ];

        $failure = null;
        if ($type === 'korektif') {
            $r = mt_rand(1, 100);
            foreach ($failures as $k => $w) {
                if (($r -= $w) <= 0) {
                    $failure = $k;
                    break;
                }
            }
            $failure ??= 'lainnya';
        }

        $tech = $this->techs[mt_rand(0, count($this->techs) - 1)];
        $assigned = $reported->copy()->addMinutes(mt_rand(20, $type === 'korektif' ? 240 : 30));
        $started = $type === 'korektif' ? $assigned->copy()->addMinutes(mt_rand(40, 20 * 60)) : $reported->copy()->addMinutes(mt_rand(5, 30));
        [$lo, $hi] = $type === 'korektif' ? $hours[$failure] : [0.75, 2];
        $completed = $started->copy()->addMinutes((int) round(($lo + ($hi - $lo) * mt_rand(0, 100) / 100) * 60));

        // Tiket korektif terbaru dibiarkan masih berjalan supaya alur kerja bisa dicoba.
        $status = 'selesai';
        if ($type === 'korektif' && $reported->gt($now->copy()->subDays(4))) {
            $status = ['baru', 'ditugaskan', 'dikerjakan'][mt_rand(0, 2)];
        }
        if ($completed->gt($now)) {
            $status = 'dikerjakan';
        }

        $ticket = Ticket::create([
            'code' => 'TKT-'.$reported->format('ym').'-'.str_pad((string) (++$this->seq), 4, '0', STR_PAD_LEFT),
            'machine_id' => $m->id,
            'customer_id' => $m->customer_id,
            'reported_by' => $type === 'korektif' ? $m->customer->users->first()?->id : User::where('role', 'admin')->value('id'),
            'technician_id' => $status === 'baru' ? null : $tech->id,
            'maintenance_schedule_id' => $schedule?->id,
            'type' => $type,
            'priority' => $type === 'preventif' ? 'sedang' : ['rendah', 'sedang', 'sedang', 'tinggi', 'tinggi'][mt_rand(0, 4)],
            'status' => $status,
            'problem' => $type === 'preventif'
                ? 'Perawatan preventif berkala (interval '.$m->type->pm_interval_days.' hari), jatuh tempo '.$schedule->due_date->translatedFormat('d F Y').'.'
                : $problems[$failure],
            'failure_category' => $status === 'selesai' ? $failure : null,
            'reported_at' => $reported,
            'assigned_at' => $status === 'baru' ? null : $assigned,
            'started_at' => in_array($status, ['dikerjakan', 'selesai']) ? $started : null,
            'completed_at' => $status === 'selesai' ? $completed : null,
        ]);

        if ($schedule) {
            $schedule->update(['ticket_id' => $ticket->id, 'status' => $status === 'selesai' ? 'selesai' : 'ditugaskan', 'completed_at' => $status === 'selesai' ? $completed : null]);
        }

        if ($status === 'dikerjakan' && $type === 'korektif') {
            $m->update(['status' => 'rusak']);
        }
        if ($status !== 'selesai') {
            return;
        }

        $items = $m->type->checklistItems();
        $report = $ticket->report()->create([
            'technician_id' => $tech->id,
            'action_taken' => $type === 'preventif'
                ? 'Perawatan berkala sesuai checklist. Mesin diuji ekstraksi dan berfungsi normal.'
                : 'Pemeriksaan dan perbaikan: '.strtolower(\App\Models\Ticket::FAILURE_CATEGORIES[$failure]).'. Komponen diganti bila perlu, mesin diuji ulang dan berfungsi normal.',
            'checklist_result' => implode("\n", $type === 'preventif' ? $items : array_slice($items, 0, mt_rand(1, 3))),
            'created_at' => $completed,
            'updated_at' => $completed,
        ]);

        $candidates = $type === 'preventif'
            ? ($cat === 'grinder' ? [['OR-KIT', 1, 20]] : [['GSK-58', 1, 45], ['DSC-1L', 1, 40], ['OR-KIT', 1, 25]])
            : $partsFor[$failure];
        foreach ($candidates as [$sku, $qty, $chance]) {
            if ($cat === 'grinder' && $sku === 'BRR-64' && $m->type->brand === 'Mahlkönig') {
                $sku = 'BRR-65';
            }
            if (mt_rand(1, 100) <= $chance) {
                $report->parts()->attach($this->parts[$sku]->id, ['qty' => $qty]);
            }
        }
    }

    /** Beberapa tiket yang masih berjalan supaya alur kerja tiap peran bisa langsung dicoba. */
    private function seedOpenTickets(): void
    {
        $now = now();
        $open = [
            // [pelanggan ke-, status, teknisi ke-, jam lalu, prioritas, keluhan]
            [1, 'baru', null, 2, 'tinggi', 'Mesin espresso tidak mau panas sejak pagi, lampu indikator boiler mati.'],
            [3, 'baru', null, 5, 'sedang', 'Steam wand lemah, susu tidak bisa di-foam dengan baik.'],
            [2, 'ditugaskan', 0, 20, 'tinggi', 'Air menetes dari group head kiri saat ekstraksi.'],
            [5, 'dikerjakan', 0, 26, 'sedang', 'Tekanan pompa turun ke 6 bar, ekstraksi terlalu cepat.'],
            [7, 'ditugaskan', 1, 30, 'rendah', 'Hasil gilingan tidak rata, motor terdengar berat.'],
        ];
        foreach ($open as [$ci, $status, $ti, $hoursAgo, $prio, $problem]) {
            $customer = Customer::orderBy('id')->skip($ci - 1)->first();
            $machine = $customer->machines()->with('type')->get()
                ->sortBy(fn ($m) => str_contains($problem, 'gilingan') ? ($m->type->category === 'grinder' ? 0 : 1) : ($m->type->category === 'espresso' ? 0 : 1))->first();
            $reported = $now->copy()->subHours($hoursAgo);
            Ticket::create([
                'code' => 'TKT-'.$reported->format('ym').'-'.str_pad((string) (++$this->seq), 4, '0', STR_PAD_LEFT),
                'machine_id' => $machine->id,
                'customer_id' => $customer->id,
                'reported_by' => $customer->users()->value('id'),
                'technician_id' => $ti === null ? null : $this->techs[$ti]->id,
                'type' => 'korektif',
                'priority' => $prio,
                'status' => $status,
                'problem' => $problem,
                'reported_at' => $reported,
                'assigned_at' => $ti === null ? null : $reported->copy()->addHour(),
                'started_at' => $status === 'dikerjakan' ? $now->copy()->subHours(1) : null,
            ]);
            if ($status === 'dikerjakan') {
                $machine->update(['status' => 'rusak']);
            }
        }
    }

    /** Nomor tiket diurutkan menurut tanggal laporan, dengan penghitung per bulan. */
    private function renumberTickets(): void
    {
        Ticket::query()->update(['code' => DB::raw("'TMP-' || id")]);
        $counter = [];
        foreach (Ticket::orderBy('reported_at')->orderBy('id')->get(['id', 'reported_at']) as $t) {
            $ym = $t->reported_at->format('ym');
            $counter[$ym] = ($counter[$ym] ?? 0) + 1;
            Ticket::whereKey($t->id)->update(['code' => 'TKT-'.$ym.'-'.str_pad((string) $counter[$ym], 4, '0', STR_PAD_LEFT)]);
        }
    }

    private function seedNotifications(): void
    {
        $admin = User::where('role', 'admin')->first();
        foreach (Ticket::with('customer', 'machine.type')->where('status', 'baru')->get() as $t) {
            AppNotification::create(['user_id' => $admin->id, 'title' => 'Tiket servis baru '.$t->code,
                'message' => $t->customer->name.' melaporkan masalah pada '.$t->machine->label().'.',
                'url' => route('tickets.show', $t, false), 'created_at' => $t->reported_at, 'updated_at' => $t->reported_at]);
        }
        foreach (Ticket::with('customer', 'machine.type')->whereIn('status', ['ditugaskan', 'dikerjakan'])->get() as $t) {
            AppNotification::create(['user_id' => $t->technician_id, 'title' => 'Tugas servis '.$t->code,
                'message' => 'Anda ditugaskan ke '.$t->customer->name.' untuk '.$t->machine->label().'.',
                'url' => route('tickets.show', $t, false), 'created_at' => $t->assigned_at, 'updated_at' => $t->assigned_at]);
        }
        $soon = MaintenanceSchedule::with('machine.customer', 'machine.type')->where('status', 'terjadwal')
            ->whereDate('due_date', '<=', now()->addDays(7))->get();
        foreach ($soon as $s) {
            AppNotification::create(['user_id' => $admin->id, 'title' => 'Perawatan preventif segera jatuh tempo',
                'message' => $s->machine->label().' di '.$s->machine->customer->name.' jatuh tempo '.$s->due_date->translatedFormat('d F Y').'.',
                'url' => route('schedules.index', [], false)]);
        }
    }
}
