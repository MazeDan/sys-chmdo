<?php

namespace App\Filament\Resources\Chamados;

use App\Filament\Resources\Chamados\Pages\CreateChamado;
use App\Filament\Resources\Chamados\Pages\EditChamado;
use App\Filament\Resources\Chamados\Pages\ListChamados;
use App\Filament\Resources\Chamados\Pages\ViewChamado;
use App\Filament\Resources\Chamados\Schemas\ChamadoForm;
use App\Filament\Resources\Chamados\Schemas\ChamadoInfolist;
use App\Filament\Resources\Chamados\Tables\ChamadosTable;
use App\Models\Chamado;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

use App\Filament\Resources\Chamados\RelationManagers\CommentsRelationManager;


use Filament\Infolists\Infolist;

class ChamadoResource extends Resource
{
    protected static ?string $model = Chamado::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Chamado';

    public static function form(Schema $schema): Schema
    {
        return ChamadoForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ChamadoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChamadosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
                    CommentsRelationManager::class,

        ];
    }
    
public static function canDelete($record): bool
{
    return auth()->user()->role === 'admin';
}
    public static function getPages(): array
    {
        return [
            'index' => ListChamados::route('/'),
            'create' => CreateChamado::route('/create'),
            'view' => ViewChamado::route('/{record}'),
            'edit' => EditChamado::route('/{record}/edit'),
        ];
    }
}
