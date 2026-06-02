<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SparePart extends Model
{
    /** @use HasFactory<\Database\Factories\SparePartFactory> */
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'vehicle_id',
        'name',
        'price',
        'purchase_date',
        'quantity',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'price'         => 'decimal:2',
            'purchase_date' => 'date',
            'quantity'      => 'integer',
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
