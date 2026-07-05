<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ViewResource\Pages;
use App\Filament\Resources\ViewResource\RelationManagers;
use App\Models\View;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class ViewResource extends Resource
{
    protected static ?string $model = View::class;

    protected static ?string $navigationIcon = 'heroicon-o-eye';

    protected static ?string $navigationGroup = 'Статистика';

    static ?string $label = 'Просмотр';

    protected static ?string $pluralLabel = 'Просмотры';

    protected static ?string $navigationLabel = 'Список просмотров';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('link', fn($q) => $q->where('user_id', auth()->id()));
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('link.short_link')
                    ->label('Короткая ссылка')
                    ->formatStateUsing(fn($state) => url($state))
                    ->copyableState(fn($state) => url($state))
                    ->copyMessage('Ссылка скопирована!')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('link.full_link')
                    ->label('Оригинальный URL')
                    ->limit(30)
                    ->copyableState(fn($state) => url($state))
                    ->copyMessage('Ссылка скопирована!')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('ip_address')
                    ->label('IP-адрес')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Дата и время')
                    ->dateTime('d.m.Y H:i:s')
                    ->sortable()
            ])
            ->filters([
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('to'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q, $from) => $q->whereDate('created_at', '>=', $from))
                            ->when($data['to'], fn($q, $to) => $q->whereDate('created_at', '<=', $to));
                    }),
            ])
            ->actions([

            ])
            ->bulkActions([
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListViews::route('/'),
        ];
    }
}
