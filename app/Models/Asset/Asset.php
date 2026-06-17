<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Asset extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'purchase_date'     => 'date:Y-m-d',
        'warranty_exp_date' => 'date:Y-m-d',
        'purchase_cost'     => 'decimal:2',
        'salvage_value'     => 'decimal:2',
    ];

    public function assetType(): BelongsTo
    {
        return $this->belongsTo(AssetType::class, 'asset_type_id', 'id');
    }

    public function assetMaintenances(): HasMany
    {
        return $this->hasMany(AssetMaintenance::class, 'asset_id', 'id');
    }

    public function assetAssignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class, 'asset_id', 'id');
    }

    public function purchaseDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }

    public function warrantyExpDate(): Attribute
    {
        return Attribute::make(get: fn($value) => Carbon::parse($value)->format('Y-m-d'));
    }
}