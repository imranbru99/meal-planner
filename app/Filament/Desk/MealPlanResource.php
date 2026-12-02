<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MealPlanResource\Pages;
use App\Models\MealPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MealPlanResource extends Resource
{
    protected static ?string $model = MealPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-cake';

    protected static ?string $navigationLabel = 'Meals';

    protected static ?string $modelLabel = 'Meal Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('breakfast')->label('Breakfast')->required()->maxLength(180),
                Forms\Components\TextInput::make('lunch')->label('Lunch')->required()->maxLength(180),
                Forms\Components\TextInput::make('dinner')->label('Dinner')->required()->maxLength(180),
                Forms\Components\Toggle::make('need_shop')->label('Need to shop'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('breakfast')->label('Breakfast')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lunch')->label('Lunch')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('dinner')->label('Dinner')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('need_shop')->label('Need to shop')->boolean(),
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
