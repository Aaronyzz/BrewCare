<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    protected $fillable = ['sku', 'name', 'price', 'stock'];

    public function workReports()
    {
        return $this->belongsToMany(WorkReport::class)->withPivot('qty');
    }
}
