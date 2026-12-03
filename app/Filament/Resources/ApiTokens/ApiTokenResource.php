<?php

namespace App\Filament\Resources\ApiTokens;

use App\Filament\Resources\ApiTokens\Pages\ManageApiTokens;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Sanctum\PersonalAccessToken;

class ApiTokenResource extends Resource
{
    protected static ?string $model = PersonalAccessToken::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    protected static ?string $modelLabel = 'MCP-token';

    protected static ?string $pluralModelLabel = 'MCP-tokens';

    protected static ?string $slug = 'mcp-tokens';

    /** @return Builder<PersonalAccessToken> */
    public static function getEloquentQuery(): Builder
    {
        return PersonalAccessToken::whereMorphedTo('tokenable', auth()->user());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Naam')
                ->placeholder('Claude op mijn laptop')
                ->required()
                ->maxLength(100),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Naam'),
                TextColumn::make('created_at')->label('Aangemaakt')->date('d/m/Y'),
                TextColumn::make('last_used_at')->label('Laatst gebruikt')->since()->placeholder('Nooit'),
            ])
            ->recordActions([
                DeleteAction::make()->label('Intrekken'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageApiTokens::route('/'),
        ];
    }
}
