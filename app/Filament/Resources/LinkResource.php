<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LinkResource\Pages;
use App\Filament\Resources\LinkResource\RelationManagers;
use App\Models\Link;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class LinkResource extends Resource
{
    protected static ?string $model = Link::class;

    protected static ?string $label = 'Ссылку';

    protected static ?string $pluralLabel = 'Ссылки';

    protected static ?string $navigationLabel = 'Список ссылок';

    protected static ?string $navigationIcon = 'heroicon-o-link';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('user_id')
                    ->default(auth()->id()),

                TextInput::make('full_link')
                    ->label('Оригинальный URL')
                    ->required()
                    ->url()
                    ->placeholder('https://example.com/page'),

                TextInput::make('short_link')
                    ->label('Короткая ссылка')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(10)
                    ->default(fn() => Str::random(6)),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_link')
                    ->label('Оригинальный URL')
                    ->copyable()
                    ->copyableState(fn($state) => url($state))
                    ->copyMessage('Ссылка скопирована!')
                    ->limit(50)
                    ->searchable(),

                TextColumn::make('short_link')
                    ->label('Короткая ссылка')
                    ->copyable()
                    ->copyableState(fn($state) => url($state))
                    ->copyMessage('Ссылка скопирована!')
                    ->formatStateUsing(fn($state) => url($state)),

                TextColumn::make('views_count')
                    ->label('Переходов')
                    ->sortable()
                    ->badge()
                    ->color(fn($state) => $state > 0 ? 'success' : 'gray'),

                TextColumn::make('created_at')
                    ->label('Создана')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                ViewAction::make(),
                DeleteAction::make(),

                Tables\Actions\Action::make('statistics')
                    ->label('Статистика')
                    ->icon('heroicon-o-chart-bar')
                    ->color('info')
                    ->modalHeading(fn(Link $record) => "Статистика для {$record->short_link}")
                    ->modalContent(fn(Link $record) => view('filament.modals.link-statistics', [
                        'link' => $record,
                        'views' => $record->views()->orderBy('created_at', 'desc')->get(),
                        'totalViews' => $record->views()->count(),
                        'uniqueViews' => $record->views()->distinct('ip_address')->count('ip_address'),
                        'viewsToday' => $record->views()->whereDate('created_at', today())->count(),
                    ]))
                    ->modalSubmitAction(false)
                    ->modalWidth('5xl'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListLinks::route('/'),
            'create' => Pages\CreateLink::route('/create'),
        ];
    }
}
