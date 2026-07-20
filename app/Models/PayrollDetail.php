<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollDetail extends Model
{
    use HasFactory;

    protected $table = 'payroll_details';

    protected $fillable = [
        'payroll_id',
        'work_task_id',
        'total_quantity',
        'rate_used',
        'subtotal',
    ];

    protected $casts = [
        'total_quantity' => 'decimal:2',
        'rate_used' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Detail belongs to one payroll.
     */
    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }

    /**
     * Detail belongs to one work task.
     */
    public function workTask(): BelongsTo
    {
        return $this->belongsTo(WorkTask::class);
    }
}