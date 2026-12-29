<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceSchedule extends Model
{
    public const STATUSES = [
        'terjadwal' => 'Terjadwal',
        'ditugaskan' => 'Ditugaskan',
        'selesai' => 'Selesai',
        'terlewat' => 'Terlewat',
    ];

    protected $fillable = ['machine_id', 'due_date', 'status', 'ticket_id', 'completed_at'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function onTime(): ?bool
    {
        if (! $this->completed_at) {
            return null;
        }

        return $this->completed_at->toDateString() <= $this->due_date->toDateString();
    }
}
