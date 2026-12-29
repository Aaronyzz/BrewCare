<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineType extends Model
{
    public const CATEGORIES = [
        'espresso' => 'Mesin espresso',
        'grinder' => 'Grinder',
        'brewer' => 'Mesin seduh otomatis',
    ];

    protected $fillable = ['brand', 'model', 'category', 'pm_interval_days', 'checklist'];

    public function machines()
    {
        return $this->hasMany(Machine::class);
    }

    public function label(): string
    {
        return $this->brand.' '.$this->model;
    }

    public function checklistItems(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $this->checklist))));
    }
}
