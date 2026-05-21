<?php

namespace App\Filament\Resources\Chamados\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Textarea;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

        public function isReadOnly(): bool
{
    return false;
}

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('comentario')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }



public function table(Table $table): Table
{
    return $table
        ->recordTitleAttribute('comentario')
        ->columns([

            TextColumn::make('user.name')
                ->label('Técnico'),

            TextColumn::make('comentario')
                ->limit(50),

            TextColumn::make('created_at')
                ->since(),
        ])
        ->headerActions([
            \Filament\Actions\CreateAction::make()
                ->label('Adicionar comentário')
                ->mutateDataUsing(function (array $data): array {

                    $data['user_id'] = auth()->id();

                    return $data;
                }),
        ]);
}
}