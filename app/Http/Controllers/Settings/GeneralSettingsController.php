<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Settings\GeneralSettings;
use Illuminate\Http\Request;

class GeneralSettingsController extends Controller
{
    //
    public function store(Request $request)
    {

        $data = $request->validate([

            'title' => "required|string|max:255",
            'timezone' => "nullable|string",

            'logo_width' => "nullable",
            'logo_height' => "nullable",
            'credit_amount' => "nullable",
            'credit_days' => "nullable|string",
            'start_date' => "nullable|date",
            'financial_year_start_month' => "nullable|integer",
            'currency_symbol_placement' => "nullable|string",
            'currency_precision' => "nullable|integer",
            'currency_id' => "nullable|integer",
        ]);

        $settings = GeneralSettings::first();
        data_set($data, 'currency_symbol', get_currency_symbol($request->currency_id));
        if ($settings) {
            $settings->update($data);
        } else {
            $settings = GeneralSettings::create($data);
        }
        config(['app.name' => $settings->title]);
        config(['def.currency_symbol' => $settings->currency_symbol]);

        setEnv('APP_NAME', '"' . $settings->title . '"');
        setEnv('APP_CURRENCY_SYMBOL', '"' . $settings->currency_symbol . '"');
        return to_route('settings.general.menu')->with('success', 'General settings updated successfully.');
    }

    public function decimals()
    {
        $settings = GeneralSettings::select('currency_precision')->first();
        return  ['decimals' => $settings->currency_precision];
    }
}
