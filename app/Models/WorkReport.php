<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkReport extends Model
{
    protected $fillable = ['ticket_id', 'technician_id', 'action_taken', 'checklist_result', 'photo_path'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function parts()
    {
        return $this->belongsToMany(SparePart::class)->withPivot('qty');
    }
}
