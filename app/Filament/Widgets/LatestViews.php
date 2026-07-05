<?php

namespace App\Filament\Widgets;

use App\Models\View;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestViews extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Последние переходы';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                View::query()
                    ->with('link')
                    ->whereHas('link', function ($query) {
                        $query->where('user_id', auth()->id());
                    })
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('link.short_link')
                    ->label('Короткая ссылка')
                    ->formatStateUsing(fn($state) => url($state))
                    ->copyable()
                    ->copyableState(fn($state) => url($state))
                    ->copyMessage('Ссылка скопирована!')
                    ->searchable(),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP-адрес')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('IP скопирован!'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Время перехода')
                    ->dateTime('d.m.Y H:i:s')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('10m');
    }
}
