<?php

namespace App\Filament\Resources\Destinations\Schemas;

use App\Filament\Support\Translatable;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DestinationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translatable::field('name', 'Nama destinasi', required: true),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Select::make('region_id')->label('Wilayah')->relationship('region', 'name')->searchable()->preload()->required(),
                Select::make('category_id')->label('Kategori')
                    ->relationship('category', 'slug')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                    ->required(),
                Toggle::make('is_featured')->label('Tampilkan di beranda'),
                Translatable::field('description', 'Deskripsi', textarea: true),
                Translatable::field('how_to_get_there', 'Cara ke sana', textarea: true),
                TextInput::make('lat')->label('Latitude')->numeric(),
                TextInput::make('lng')->label('Longitude')->numeric(),
                TextInput::make('cover')->label('Path foto sampul'),
            ])->columns(2);
    }
}
