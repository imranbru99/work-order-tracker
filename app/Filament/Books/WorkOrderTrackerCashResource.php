<?php

namespace App\Filament\Books;

use App\Filament\Books\WorkOrderTrackerCashResource\Pages;
use App\Models\WorkOrderTrackerCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WorkOrderTrackerCashResource extends Resource
{
    protected static ?string $model = WorkOrderTrackerCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Lumenhouse';

    protected static ?string $modelLabel = 'Money · Lumenhouse';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('money_title')->label('Money record')->required()->maxLength(180),
                Forms\Components\TextInput::make('paid_amount')->label('Paid')->numeric(),
                Forms\Components\DatePicker::make('chase_on')->label('Chase on'),
                Forms\Components\Toggle::make('receipt_sent')->label('Receipt sent'),
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
                Forms\Components\Toggle::make('approved_flag')->label('Approved'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('money_title')->label('Money record')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('paid_amount')->label('Paid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('chase_on')->label('Chase on')->date()->sortable(),
                Tables\Columns\IconColumn::make('receipt_sent')->label('Receipt sent')->boolean(),
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('approved_flag')->label('Approved')->boolean(),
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
