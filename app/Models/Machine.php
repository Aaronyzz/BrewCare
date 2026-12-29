<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    public const STATUSES = [
        'aktif' => 'Aktif',
        'rusak' => 'Sedang rusak',
        'nonaktif' => 'Nonaktif',
    ];

    protected $fillable = ['customer_id', 'machine_type_id', 'serial_number', 'install_date', 'warranty_until', 'location_note', 'status'];

    protected function casts(): array
    {
        return [
            'install_date' => 'date',
            'warranty_until' => 'date',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function type()
    {
        return $this->belongsTo(MachineType::class, 'machine_type_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function schedules()
    {
        return $this->hasMany(MaintenanceSchedule::class);
    }

    public function label(): string
    {
        return ($this->type?->label() ?? 'Mesin').' · '.$this->serial_number;
    }

    public function underWarranty(): bool
    {
        return $this->warranty_until && $this->warranty_until->isFuture();
    }
}
