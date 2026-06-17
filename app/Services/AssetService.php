<?php

namespace App\Services;

use Illuminate\Support\Carbon;

class AssetService
{
    /**
     * Create a new class instance.
     */
    public static function asset(object $assetDetail)
    {

        $depreciationPercentage = 0;
        $depreciationValue = 0;
        $currentValue = 0;

        if ($assetDetail->depreciation == 'no_depreciation') {
            $currentValue = round($assetDetail->purchase_cost, 2);
        } elseif ($assetDetail->depreciation == 'straight_line') {

            $daysElapsed = Carbon::parse($assetDetail->purchase_date)->diffInDays(now()->toDateString());

            $depreciationPercentage = min(($daysElapsed / ($assetDetail->useful_life * 365)) * 100, 100);

            $depreciationValue = (($assetDetail->purchase_cost - $assetDetail->salvage_value) * $depreciationPercentage) / 100;

            $currentValue = round(max($assetDetail->purchase_cost - $depreciationValue, $assetDetail->salvage_value), 2);
        } elseif ($assetDetail->depreciation == 'reducing_balance') {

            $rate = (1 / $assetDetail->useful_life) * 2;

            $years = Carbon::parse($assetDetail->purchase_date)->diffInYears(now()->toDateString());

            $depreciationPercentage = min(($years / $assetDetail->useful_life) * 100, 100);

            $residualValue = $assetDetail->purchase_cost * pow(1 - $rate, $years);

            $currentValue = round(max($residualValue, $assetDetail->salvage_value), 2);

            $depreciationValue = round(abs($assetDetail->purchase_cost - $currentValue), 2);
        }

        return
            [
                'depreciation_percentage'   => round($depreciationPercentage, 2),
                'depreciation_value'        => round($depreciationValue, 2),
                'current_value'             => round($currentValue, 2)
            ];
    }
}