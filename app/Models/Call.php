<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Manager;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Observers\CallObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;


#[ObservedBy([CallObserver::class])]
class Call extends Model
{
    protected $fillable = [
        'lead_id',
        'manager_id',
        'duration',
        'result'
    ];

    public function lead(): BelongsTo {
        return $this->belongsTo(Lead::class);
    }

    public function manager(): BelongsTo {
        return $this->belongsTo(Manager::class);
    }
}
