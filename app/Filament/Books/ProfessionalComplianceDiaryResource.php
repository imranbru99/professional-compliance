<?php

namespace App\Filament\Books;

use App\Filament\Books\ProfessionalComplianceDiaryResource\Pages;
use App\Models\ProfessionalComplianceDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfessionalComplianceDiaryResource extends Resource
{
    protected static ?string $model = ProfessionalComplianceDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Metrogate';

    protected static ?string $modelLabel = 'Diary · Metrogate';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\Textarea::make('entry_body')->label('What happened')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('attachment_ref')->label('File reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('cost_impact')->label('Cost impact')->numeric(),
                Forms\Components\DatePicker::make('happened_on')->label('Happened'),
                Forms\Components\DateTimePicker::make('happened_at')->label('Time'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('entry_body')->label('What happened')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('attachment_ref')->label('File reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cost_impact')->label('Cost impact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('happened_on')->label('Happened')->date()->sortable(),
                Tables\Columns\TextColumn::make('happened_at')->label('Time')->date()->sortable(),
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
