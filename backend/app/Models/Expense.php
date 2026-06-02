<?php

namespace App\Models;

use App\Enums\ExpenseType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Expense extends Model
{
    /** @use HasFactory<\Database\Factories\ExpenseFactory> */
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'vehicle_id',
        'type',
        'description',
        'amount',
        'mileage',
        'date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type'   => ExpenseType::class,
            'amount' => 'decimal:2',
            'mileage' => 'integer',
            'date'   => 'date',
        ];
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty();
    }
}
