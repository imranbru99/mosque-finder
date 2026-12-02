<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MasjidCardResource\Pages;
use App\Models\MasjidCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MasjidCardResource extends Resource
{
    protected static ?string $model = MasjidCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Masjids';

    protected static ?string $modelLabel = 'Mosque Finder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('masjid_name')->label('Masjid')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\TextInput::make('jumuah_time')->label('Jumuah')->required()->maxLength(180),
                Forms\Components\Toggle::make('sisters_space')->label('Sisters space'),
                Forms\Components\Select::make('madhhab')->label('Khutbah')->options(['hanafi' => 'Hanafi', 'maliki' => 'Maliki', 'shafii' => 'Shafii', 'hanbali' => 'Hanbali', 'mixed' => 'Mixed'])->required(),
                Forms\Components\DatePicker::make('visited_on')->label('Last visit'),
                Forms\Components\Textarea::make('directions')->label('Directions')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('masjid_name')->label('Masjid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('jumuah_time')->label('Jumuah')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('sisters_space')->label('Sisters space')->boolean(),
                Tables\Columns\TextColumn::make('madhhab')->label('Khutbah')->badge()->searchable(),
                Tables\Columns\TextColumn::make('visited_on')->label('Last visit')->date()->sortable(),
                Tables\Columns\TextColumn::make('directions')->label('Directions')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
