<?php

namespace App\Models\Asset;

use App\Models\employee\Employee;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class AssetAssignment extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'checkout_date'         => 'date:Y-m-d',
        'expected_return_date'  => 'date:Y-m-d',
        'checkin_date'          => 'date:Y-m-d',
    ];
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id', 'id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }


    public function checkoutDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function checkinDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}