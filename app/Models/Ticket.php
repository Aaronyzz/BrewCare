<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    public const STATUSES = [
        'baru' => 'Baru',
        'ditugaskan' => 'Ditugaskan',
        'dikerjakan' => 'Dikerjakan',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const TYPES = [
        'korektif' => 'Korektif',
        'preventif' => 'Preventif',
    ];

    public const PRIORITIES = [
        'rendah' => 'Rendah',
        'sedang' => 'Sedang',
        'tinggi' => 'Tinggi',
    ];

    public const FAILURE_CATEGORIES = [
        'tekanan' => 'Tekanan pompa',
        'suhu' => 'Suhu boiler',
        'bocor' => 'Kebocoran / gasket',
        'kerak' => 'Kerak pada boiler',
        'grinder' => 'Burr grinder aus',
        'kelistrikan' => 'Kelistrikan',
        'steam' => 'Steam wand tersumbat',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'code', 'machine_id', 'customer_id', 'reported_by', 'technician_id', 'maintenance_schedule_id',
        'type', 'priority', 'status', 'problem', 'failure_category',
        'reported_at', 'assigned_at', 'started_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'datetime',
            'assigned_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function schedule()
    {
        return $this->belongsTo(MaintenanceSchedule::class, 'maintenance_schedule_id');
    }

    public function report()
    {
        return $this->hasOne(WorkReport::class);
    }

    public function repairHours(): ?float
    {
        if (! $this->started_at || ! $this->completed_at) {
            return null;
        }

        return round($this->started_at->diffInMinutes($this->completed_at) / 60, 1);
    }

    public static function nextCode(): string
    {
        $prefix = 'TKT-'.now()->format('ym').'-';
        $last = static::where('code', 'like', $prefix.'%')->orderByDesc('code')->value('code');
        $n = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
