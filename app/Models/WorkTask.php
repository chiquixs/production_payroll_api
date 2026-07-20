<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkTask extends Model
{
    use HasFactory;

    protected $table = 'work_tasks';

    protected $fillable = [
        'work_category_id',
        'name',
        'unit',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Task belongs to one category.
     */
    public function workCategory(): BelongsTo
    {
        return $this->belongsTo(WorkCategory::class);
    }

    /**
     * Task can have multiple rates.
     */
    public function workRates(): HasMany
    {
        return $this->hasMany(WorkRate::class);
    }

    /**
     * Task can appear in many daily work entries.
     */
    public function dailyWorkEntries(): HasMany
    {
        return $this->hasMany(DailyWorkEntry::class);
    }

    /**
     * Task can appear in many payroll details.
     */
    public function payrollDetails(): HasMany
    {
        return $this->hasMany(PayrollDetail::class);
    }
}