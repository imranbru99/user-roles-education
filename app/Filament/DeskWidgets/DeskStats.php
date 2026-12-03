<?php

namespace App\Filament\DeskWidgets;

use App\Models\UserRolesEducationRecord;
use App\Models\UserRolesEducationParty;
use App\Models\UserRolesEducationCash;
use App\Models\UserRolesEducationCrew;
use App\Models\UserRolesEducationSupply;
use App\Models\UserRolesEducationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('User Roles Education', (string) UserRolesEducationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · User Roles Education', (string) UserRolesEducationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Ivoryroom', (string) UserRolesEducationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) UserRolesEducationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · User Roles Education', (string) UserRolesEducationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ivoryroom', (string) UserRolesEducationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
