<?php

namespace App\Filament\DeskWidgets;

use App\Models\BatchTrackerRecord;
use App\Models\BatchTrackerParty;
use App\Models\BatchTrackerCash;
use App\Models\BatchTrackerCrew;
use App\Models\BatchTrackerSupply;
use App\Models\BatchTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Batch Tracker', (string) BatchTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Batch Tracker', (string) BatchTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Riverforge', (string) BatchTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Doha', (string) BatchTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Batch Tracker', (string) BatchTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Riverforge', (string) BatchTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
