<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TimeNoteResource\Pages;
use App\Models\TimeNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TimeNoteResource extends Resource
{
    protected static ?string $model = TimeNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Log';

    protected static ?string $modelLabel = 'Time Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('hour_block')->label('Hour')->required()->maxLength(180),
                Forms\Components\TextInput::make('spent_on')->label('Spent on')->required()->maxLength(180),
                Forms\Components\Toggle::make('worth')->label('Worth it'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('hour_block')->label('Hour')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('spent_on')->label('Spent on')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('worth')->label('Worth it')->boolean(),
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
