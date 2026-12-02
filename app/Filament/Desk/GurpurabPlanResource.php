<?php

namespace App\Filament\Desk;

use App\Filament\Desk\GurpurabPlanResource\Pages;
use App\Models\GurpurabPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GurpurabPlanResource extends Resource
{
    protected static ?string $model = GurpurabPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Gurpurabs';

    protected static ?string $modelLabel = 'Sikh Festival Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('gurpurab_name')->label('Gurpurab')->required()->maxLength(180),
                Forms\Components\DatePicker::make('falls_on')->label('Date'),
                Forms\Components\TextInput::make('gurdwara_name')->label('Gurdwara')->required()->maxLength(180),
                Forms\Components\Toggle::make('nagar_kirtan')->label('Nagar kirtan'),
                Forms\Components\TextInput::make('langar_menu')->label('Langar')->required()->maxLength(180),
                Forms\Components\TextInput::make('sevadars_needed')->label('Sevadars needed')->numeric(),
                Forms\Components\Textarea::make('plan')->label('Plan')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('gurpurab_name')->label('Gurpurab')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('falls_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('gurdwara_name')->label('Gurdwara')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('nagar_kirtan')->label('Nagar kirtan')->boolean(),
                Tables\Columns\TextColumn::make('langar_menu')->label('Langar')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sevadars_needed')->label('Sevadars needed')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('plan')->label('Plan')->limit(40)->toggleable(),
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
