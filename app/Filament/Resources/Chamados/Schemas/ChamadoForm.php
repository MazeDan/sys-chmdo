<?php

namespace App\Filament\Resources\Chamados\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ChamadoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('titulo')
                    ->required(),

                Textarea::make('descricao')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('setor')
                    ->required(),

                TextInput::make('patrimonio')
                    ->required(),

                Select::make('status')
                    ->options([
                        'aberto' => 'Aberto',
                        'em_andamento' => 'Em andamento',
                        'resolvido' => 'Resolvido',
                    ])
                    ->default('aberto')
                    ->required(),

                Select::make('tecnico_id')
                    ->label('Técnico responsável')
                    ->relationship(
                        'tecnico',
                        'name',
                        fn ($query) =>
                            $query->where('role', 'tecnico')
                    )
                    ->searchable()
                    ->preload(),

            ]);
    }
}