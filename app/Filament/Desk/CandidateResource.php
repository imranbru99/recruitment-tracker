<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CandidateResource\Pages;
use App\Models\Candidate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CandidateResource extends Resource
{
    protected static ?string $model = Candidate::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-plus';

    protected static ?string $navigationLabel = 'Hiring';

    protected static ?string $modelLabel = 'Recruitment Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Candidate')->required()->maxLength(180),
                Forms\Components\TextInput::make('role')->label('Role')->required()->maxLength(180),
                Forms\Components\Select::make('stage')->label('Stage')->options(['applied' => 'Applied', 'talk' => 'Talk', 'offer' => 'Offer', 'joined' => 'Joined', 'no' => 'No'])->required(),
                Forms\Components\TextInput::make('next_step')->label('Next')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Candidate')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role')->label('Role')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stage')->label('Stage')->badge()->searchable(),
                Tables\Columns\TextColumn::make('next_step')->label('Next')->searchable()->sortable(),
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
