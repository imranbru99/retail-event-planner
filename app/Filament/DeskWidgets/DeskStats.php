<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailEventPlannerRecord;
use App\Models\RetailEventPlannerParty;
use App\Models\RetailEventPlannerCash;
use App\Models\RetailEventPlannerCrew;
use App\Models\RetailEventPlannerSupply;
use App\Models\RetailEventPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Event Planner', (string) RetailEventPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Event Planner', (string) RetailEventPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Vividlane', (string) RetailEventPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) RetailEventPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Event Planner', (string) RetailEventPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Vividlane', (string) RetailEventPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}
