<?php

namespace App\Filament\Resources\Brandings;

use App\Filament\Resources\Brandings\Pages\CreateBranding;
use App\Filament\Resources\Brandings\Pages\EditBranding;
use App\Filament\Resources\Brandings\Pages\ListBrandings;
use App\Filament\Resources\Brandings\Schemas\BrandingForm;
use App\Models\Branding;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BrandingResource extends Resource
{
    protected static ?string $model = Branding::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?string $modelLabel = 'branding';

    protected static ?string $pluralModelLabel = 'brandings';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return BrandingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Naam')->searchable(),
                TextColumn::make('header_text')->label('Kopregel'),
                TextColumn::make('courses_count')->label('Vakken')->counts('courses'),
                IconColumn::make('is_default')->label('Standaard')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBrandings::route('/'),
            'create' => CreateBranding::route('/create'),
            'edit' => EditBranding::route('/{record}/edit'),
        ];
    }
}
