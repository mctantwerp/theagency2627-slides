<?php

namespace App\Filament\Resources\Courses;

use App\Filament\Forms\SlugFields;
use App\Filament\Resources\Courses\Pages\ManageCourses;
use App\Models\Branding;
use App\Models\Course;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $modelLabel = 'vak';

    protected static ?string $pluralModelLabel = 'vakken';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')->label('Code')->placeholder('2.1')->required()->maxLength(20),
            ...SlugFields::make('name', 'Naam'),
            Select::make('branding_id')
                ->label('Branding')
                ->relationship('branding', 'name')
                ->placeholder('Standaardbranding')
                ->live()
                ->afterStateUpdated(fn (Set $set) => $set('branding_color_id', null)),
            Select::make('branding_color_id')
                ->label('Kleur')
                ->options(fn (Get $get): array => self::colorsOf($get('branding_id')))
                ->placeholder('Eerste kleur van de branding')
                ->in(fn (Get $get): array => array_keys(self::colorsOf($get('branding_id')))),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->defaultSort('position')
            ->paginated(false)
            ->columns([
                TextColumn::make('code')->label('Code'),
                TextColumn::make('name')->label('Naam'),
                ColorColumn::make('accent')->label('Kleur')->state(fn (Course $record): string => $record->accent()),
                TextColumn::make('branding.name')->label('Branding')->placeholder('Standaard'),
                TextColumn::make('decks_count')->label('Decks')->counts('decks'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->hidden(fn (Course $record): bool => $record->decks()->exists()),
            ]);
    }

    /** @return array<int, string> */
    private static function colorsOf(int|string|null $brandingId): array
    {
        $branding = Branding::find($brandingId) ?? Branding::default();

        return $branding->colors->pluck('name', 'id')->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCourses::route('/'),
        ];
    }
}
