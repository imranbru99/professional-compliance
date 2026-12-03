<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalComplianceRecord;
use App\Models\ProfessionalComplianceParty;
use App\Models\ProfessionalComplianceCash;
use App\Models\ProfessionalComplianceCrew;
use App\Models\ProfessionalComplianceSupply;
use App\Models\ProfessionalComplianceDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Compliance', (string) ProfessionalComplianceRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Compliance', (string) ProfessionalComplianceParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live party rows')->color('primary'),            Stat::make('Money · Metrogate', (string) ProfessionalComplianceCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Stockholm', (string) ProfessionalComplianceCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Compliance', (string) ProfessionalComplianceSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metrogate', (string) ProfessionalComplianceDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SEK') . ' · live diary rows')->color('primary'),
        ];
    }
}
