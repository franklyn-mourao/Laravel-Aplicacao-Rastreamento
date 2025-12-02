<?php

namespace App\Filament\Resources\Clientes;

use BackedEnum;
use App\Models\Cliente;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use App\Filament\Resources\Clientes\Pages\EditCliente;
use App\Filament\Resources\Clientes\Pages\ViewCliente;
use App\Filament\Resources\Clientes\Pages\ListClientes;
use App\Filament\Resources\Clientes\Pages\CreateCliente;
use App\Filament\Resources\Clientes\Schemas\ClienteForm;
use App\Filament\Resources\Clientes\Tables\ClientesTable;
use App\Filament\Resources\Clientes\Schemas\ClienteInfolist;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

class ClienteResource extends Resource
{
    protected static ?string $model = Cliente::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Cliente';

    public static function form(Schema $schema): Schema
    {
        //return ClienteForm::configure($schema);
        return $schema
            ->schema([
                TextInput::make('nome')->required(),
                TextInput::make('telefone')->required(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ClienteInfolist::configure($schema);
    }

    /* Funcao origianl antes da alteração
        public static function table(Table $table): Table
        {
            return ClientesTable::configure($table);
        }
     */

    public static function table(Table $table): Table
    {
        // 1. Configura a tabela base (isso define AÇÕES, FILTROS e COLUNAS existentes)
        $table = ClientesTable::configure($table);

        // 2. Define as novas colunas que queremos adicionar
        $newColumns = [
            TextColumn::make('nome')->sortable()->searchable(),
            TextColumn::make('telefone')->searchable()->label('Telefone de Contato'),
        ];

        // 3. Obtém as colunas já existentes na tabela
        $existingColumns = $table->getColumns();

        // 4. Combina (merge) as novas colunas com as existentes, colocando as novas primeiro.
        // '...' é o operador spread do PHP.
        $allColumns = array_merge($newColumns, $existingColumns);

        // 5. Retorna a tabela, definindo AGORA a lista completa de colunas.
        return $table->columns($allColumns);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClientes::route('/'),
            'create' => CreateCliente::route('/create'),
            'view' => ViewCliente::route('/{record}'),
            'edit' => EditCliente::route('/{record}/edit'),
        ];
    }
}
