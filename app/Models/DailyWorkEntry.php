<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyWorkEntry extends Model
{
    use HasFactory;

    protected $table = 'daily_work_entries';

    protected $fillable = [
        'employee_id',
        'work_task_id',
        'entry_date',
        'quantity',
        'rate_snapshot',
        'is_locked',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'quantity' => 'decimal:2',
        'rate_snapshot' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'is_locked' => 'boolean',
    ];

    /**
     * Entry belongs to one employee.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Entry belongs to one work task.
     */
    public function workTask(): BelongsTo
    {
        return $this->belongsTo(WorkTask::class);
    }
}