<?php

namespace App\Filament\Widgets;

use App\Models\Link;
use App\Models\View;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $userId = auth()->id();

        $totalLinks = Link::where('user_id', $userId)->count();

        $totalViews = View::whereHas('link', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count();

        $uniqueVisitors = View::whereHas('link', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->distinct('ip_address')->count('ip_address');

        $viewsToday = View::whereHas('link', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->whereDate('created_at', today())->count();

        return [
            Stat::make('Всего ссылок', $totalLinks)
                ->description('Создано ссылок')
                ->descriptionIcon('heroicon-m-link')
                ->color('primary')
                ->icon('heroicon-s-link'),

            Stat::make('Всего переходов', $totalViews)
                ->description('Кликов по ссылкам')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->icon('heroicon-s-chart-bar'),

            Stat::make('Уникальных посетителей', $uniqueVisitors)
                ->description('Уникальные IP-адреса')
                ->descriptionIcon('heroicon-m-users')
                ->color('warning')
                ->icon('heroicon-s-user-group'),

            Stat::make('Переходов сегодня', $viewsToday)
                ->description('За текущий день')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info')
                ->icon('heroicon-s-clock'),
        ];
    }
}
