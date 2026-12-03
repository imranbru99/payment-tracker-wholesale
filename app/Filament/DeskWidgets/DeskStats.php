<?php

namespace App\Filament\DeskWidgets;

use App\Models\PaymentTrackerWholesaleRecord;
use App\Models\PaymentTrackerWholesaleParty;
use App\Models\PaymentTrackerWholesaleCash;
use App\Models\PaymentTrackerWholesaleCrew;
use App\Models\PaymentTrackerWholesaleSupply;
use App\Models\PaymentTrackerWholesaleDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Payment Tracker Wholesale', (string) PaymentTrackerWholesaleRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Payment Tracker Wholesale', (string) PaymentTrackerWholesaleParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanternbarn', (string) PaymentTrackerWholesaleCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Austin', (string) PaymentTrackerWholesaleCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Payment Tracker Wholesale', (string) PaymentTrackerWholesaleSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanternbarn', (string) PaymentTrackerWholesaleDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live diary rows')->color('primary'),
        ];
    }
}
