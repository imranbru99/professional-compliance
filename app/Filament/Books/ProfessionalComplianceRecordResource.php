<?php

namespace App\Filament\Books;

use App\Filament\Books\ProfessionalComplianceRecordResource\Pages;
use App\Models\ProfessionalComplianceRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfessionalComplianceRecordResource extends Resource
{
    protected static ?string $model = ProfessionalComplianceRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Professional Compliance';

    protected static ?string $modelLabel = 'Professional Compliance';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('control_name')->label('Control')->required()->maxLength(180),
                Forms\Components\TextInput::make('rule_ref')->label('Rule reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('finding_count')->label('Findings')->numeric(),
                Forms\Components\Select::make('priority_band')->label('Priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
                Forms\Components\DateTimePicker::make('window_end')->label('Window end'),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('control_name')->label('Control')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rule_ref')->label('Rule reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('finding_count')->label('Findings')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('priority_band')->label('Priority')->badge()->searchable(),
                Tables\Columns\TextColumn::make('window_end')->label('Window end')->date()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
