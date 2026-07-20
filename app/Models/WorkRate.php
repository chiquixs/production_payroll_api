<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkRate extends Model
{
    use HasFactory;

    protected $table = 'work_rates';

    protected $fillable = [
        'work_task_id',
        'rate',
        'effective_from',
        'effective_until',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'effective_from' => 'date',
        'effective_until' => 'date',
    ];

    /**
     * Rate belongs to one work task.
     */
    public function workTask(): BelongsTo
    {
        return $this->belongsTo(WorkTask::class);
    }
}