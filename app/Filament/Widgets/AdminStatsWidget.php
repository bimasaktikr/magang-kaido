<?php

namespace App\Filament\Widgets;

use App\Models\Application;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class AdminStatsWidget extends BaseWidget
{
    public static function canView(): bool
    {
        // Only visible to users who are NOT applicants (i.e. Admin)
        return Auth::check() && !Auth::user()->hasRole('Applicant');
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Pendaftar', Application::count())
                ->description('Total seluruh aplikasi masuk')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Diterima', Application::where('status', 'diterima')->count())
                ->description('Aplikasi yang telah disetujui')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Ditolak', Application::where('status', 'ditolak')->count())
                ->description('Aplikasi yang ditolak')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make('Diproses / Hold', Application::whereIn('status', ['diproses', 'hold'])->count())
                ->description('Aplikasi dalam antrean')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
