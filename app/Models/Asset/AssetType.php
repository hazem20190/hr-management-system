<?php

namespace App\Models\Asset;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetType extends Model
{
    protected $guarded = ['id'];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'asset_type_id', 'id');
    }
}