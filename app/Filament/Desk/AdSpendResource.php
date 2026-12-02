<?php

namespace App\Filament\Desk;

use App\Filament\Desk\AdSpendResource\Pages;
use App\Models\AdSpend;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AdSpendResource extends Resource
{
    protected static ?string $model = AdSpend::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Ads';

    protected static ?string $modelLabel = 'Ad Spend Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\TextInput::make('platform')->label('Platform')->required()->maxLength(180),
                Forms\Components\TextInput::make('spend')->label('Spend')->numeric(),
                Forms\Components\TextInput::make('clicks')->label('Clicks')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('platform')->label('Platform')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('spend')->label('Spend')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('clicks')->label('Clicks')->searchable()->sortable(),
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
