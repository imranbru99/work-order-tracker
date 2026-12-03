<?php

namespace App\Filament\DeskWidgets;

use App\Models\WorkOrderTrackerRecord;
use App\Models\WorkOrderTrackerParty;
use App\Models\WorkOrderTrackerCash;
use App\Models\WorkOrderTrackerCrew;
use App\Models\WorkOrderTrackerSupply;
use App\Models\WorkOrderTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Work Order Tracker', (string) WorkOrderTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Work Order Tracker', (string) WorkOrderTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumenhouse', (string) WorkOrderTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) WorkOrderTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Work Order Tracker', (string) WorkOrderTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumenhouse', (string) WorkOrderTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
