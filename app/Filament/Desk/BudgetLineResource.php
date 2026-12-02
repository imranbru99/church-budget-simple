<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BudgetLineResource\Pages;
use App\Models\BudgetLine;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BudgetLineResource extends Resource
{
    protected static ?string $model = BudgetLine::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationLabel = 'Budget';

    protected static ?string $modelLabel = 'Church Budget Simple';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('line_name')->label('Line')->required()->maxLength(180),
                Forms\Components\TextInput::make('set_amount')->label('Amount set')->numeric(),
                Forms\Components\TextInput::make('spent_amount')->label('Spent')->numeric(),
                Forms\Components\TextInput::make('ministry')->label('Ministry')->required()->maxLength(180),
                Forms\Components\DatePicker::make('as_of')->label('As of'),
                Forms\Components\Toggle::make('over')->label('Over budget'),
                Forms\Components\Textarea::make('vestry_note')->label('Vestry note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('line_name')->label('Line')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('set_amount')->label('Amount set')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('spent_amount')->label('Spent')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('ministry')->label('Ministry')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('as_of')->label('As of')->date()->sortable(),
                Tables\Columns\IconColumn::make('over')->label('Over budget')->boolean(),
                Tables\Columns\TextColumn::make('vestry_note')->label('Vestry note')->limit(40)->toggleable(),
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
