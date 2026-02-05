<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Manager;
use App\Models\Call;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'manager_id',
        'status,'
    ];

    public function manager(): BelongsTo {
        return $this->belongsTo(Manager::class);
    }

    public function calls(): HasMany {
        return $this->hasMany(Call::class);
    }
}
