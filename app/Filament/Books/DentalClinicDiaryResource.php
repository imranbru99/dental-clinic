<?php

namespace App\Filament\Books;

use App\Filament\Books\DentalClinicDiaryResource\Pages;
use App\Models\DentalClinicDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DentalClinicDiaryResource extends Resource
{
    protected static ?string $model = DentalClinicDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Ridgehall';

    protected static ?string $modelLabel = 'Diary · Ridgehall';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('next_step')->label('Next step')->required()->maxLength(180),
                Forms\Components\Textarea::make('diary_note')->label('Extra note')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('closed_flag')->label('Closed'),
                Forms\Components\Textarea::make('entry_body')->label('What happened')->rows(4)->columnSpanFull(),
                Forms\Components\Select::make('severity')->label('Severity')->options(['info' => 'Info', 'watch' => 'Watch', 'act' => 'Act', 'stop' => 'Stop'])->required(),
                Forms\Components\TextInput::make('minutes_spent')->label('Minutes')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('next_step')->label('Next step')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('diary_note')->label('Extra note')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('closed_flag')->label('Closed')->boolean(),
                Tables\Columns\TextColumn::make('entry_body')->label('What happened')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('severity')->label('Severity')->badge()->searchable(),
                Tables\Columns\TextColumn::make('minutes_spent')->label('Minutes')->searchable()->sortable(),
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
