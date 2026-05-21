<?php

namespace App\Filament\Resources\Chamados\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

use Filament\Actions\Action;


class ChamadosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

            
                TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(40)
                    ->icon('heroicon-o-ticket'),

                TextColumn::make('setor')
                    ->label('Setor')
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-building-office'),

                TextColumn::make('patrimonio')
                    ->label('Patrimônio')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('gray')
                    ->icon('heroicon-o-hashtag'),

                

                     TextColumn::make('patrimonio')
                    ->label('Patrimônio')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('gray')
                    ->icon('heroicon-o-hashtag'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'aberto' => 'Aberto',
                        'em_andamento' => 'Em andamento',
                        'resolvido' => 'Resolvido',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'aberto' => 'danger',
                        'em_andamento' => 'warning',
                        'resolvido' => 'success',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'aberto' => 'heroicon-o-exclamation-circle',
                        'em_andamento' => 'heroicon-o-clock',
                        'resolvido' => 'heroicon-o-check-circle',
                        default => 'heroicon-o-question-mark-circle',
                    }),

                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->sinceTooltip()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Atualizado')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->defaultSort('created_at', 'desc')

            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'aberto' => 'Aberto',
                        'em_andamento' => 'Em andamento',
                        'resolvido' => 'Resolvido',
                    ]),
            ])

            ->recordActions([
                ViewAction::make()
                    ->label('Visualizar'),

                EditAction::make()
                    ->label('Editar'),


                    
                Action::make('assumir')
            
                    ->action(function ($record) {
                    $record->update([
                        'tecnico_id' => auth()->id(),
                        'status' => 'em_andamento',
                    ]);
                })      ->visible(fn ($record) =>
                         $record->tecnico_id === null),

                Action::make('em_andamento')
                        ->label('Em andamento')
                        ->icon('heroicon-o-clock')
                        ->color('warning')

                        ->action(function ($record) {

                            $record->update([
                                'status' => 'em_andamento',
                            ]);
                        })

                        ->visible(fn ($record) =>
                            $record->status !== 'em_andamento'
                        ),

                        Action::make('resolver')
        ->label('Resolver')
        ->icon('heroicon-o-check-circle')
        ->color('success')

        ->action(function ($record) {

            $record->update([
                'status' => 'resolvido',
            ]);
        })

        ->visible(fn ($record) =>
            $record->status !== 'resolvido'
        ),

        

    Action::make('reabrir')
        ->label('Reabrir')
        ->icon('heroicon-o-arrow-path')
        ->color('danger')

        ->action(function ($record) {

            $record->update([
                'status' => 'aberto',
            ]);
        })

        ->visible(fn ($record) =>
            $record->status === 'resolvido'
        ),



            ])

            

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->striped();
    }
}