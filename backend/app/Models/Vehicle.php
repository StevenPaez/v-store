<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Vehicle extends Model
{
    /** @use HasFactory<\Database\Factories\VehicleFactory> */
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'brand',
        'model',
        'year',
        'color',
        'license_plate',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    public function setLicensePlateAttribute(string $value): void
    {
        $this->attributes['license_plate'] = strtoupper(preg_replace('/\s+/', '', $value));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function spareParts()
    {
        return $this->hasMany(SparePart::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty();
    }
}
