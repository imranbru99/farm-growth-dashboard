<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmGrowthDashboardRecord;
use App\Models\FarmGrowthDashboardParty;
use App\Models\FarmGrowthDashboardCash;
use App\Models\FarmGrowthDashboardCrew;
use App\Models\FarmGrowthDashboardSupply;
use App\Models\FarmGrowthDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Growth Dashboard', (string) FarmGrowthDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Growth Dashboard', (string) FarmGrowthDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Goldenpost', (string) FarmGrowthDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) FarmGrowthDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Growth Dashboard', (string) FarmGrowthDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Goldenpost', (string) FarmGrowthDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
