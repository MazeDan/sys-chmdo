<?php

namespace App\Filament\Resources\Chamados\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\TextEntry\TextEntrySize;

use Filament\Schemas\Schema;

class ChamadoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informações do Chamado')
                    ->icon('heroicon-o-ticket')
                    ->schema([
                        TextEntry::make('titulo')
                            ->label('Título')
                            ->weight('bold')
                            ->placeholder('Sem título'),

                        TextEntry::make('descricao')
                            ->label('Descrição')
                            ->markdown()
                            ->columnSpanFull()
                            ->placeholder('Sem descrição'),

                                TextEntry::make('tecnico.name')
                            ->label('Técnico responsável')
                            ->badge()
                            ->color('info')
                            ->icon('heroicon-o-user')
                    ])
                    ->columns(2),

                Section::make('Equipamento')
                    ->icon('heroicon-o-computer-desktop')
                    ->schema([
                        TextEntry::make('setor')
                            ->label('Setor')
                            ->icon('heroicon-o-building-office'),

                        TextEntry::make('patrimonio')
                            ->label('Patrimônio')
                            ->icon('heroicon-o-hashtag'),
                    ])
                    ->columns(2),

                Section::make('Status e Datas')
                    ->icon('heroicon-o-clock')
                    ->schema([
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'aberto' => 'danger',
                                'em_andamento' => 'warning',
                                'resolvido' => 'success',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'aberto' => 'Aberto',
                                'em_andamento' => 'Em andamento',
                                'resolvido' => 'Resolvido',
                                default => ucfirst($state),
                            }),

                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i')
                            ->icon('heroicon-o-calendar')
                            ->placeholder('-'),

                        TextEntry::make('updated_at')
                            ->label('Última atualização')
                            ->since()
                            ->icon('heroicon-o-arrow-path')
                            ->placeholder('-'),
                    ])
                    ->columns(3),
            ]);
    }
}