<?php

namespace App\Models;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable=['title','destination','start_date','end_date','budget','is_public','status'];
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function activities():HasMany
    {
        return $this->hasMany(Activity::class);
    }
}
