<?php

namespace App\Models;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable=['name','category','cost','date'];
    public function trip():BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
