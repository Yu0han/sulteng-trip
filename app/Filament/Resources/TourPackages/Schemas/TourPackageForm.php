<?php

namespace App\Filament\Resources\TourPackages\Schemas;

use App\Filament\Support\Translatable;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TourPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translatable::field('title', 'Judul paket', required: true),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Toggle::make('is_active')->label('Aktif')->default(true),
                Translatable::field('summary', 'Ringkasan', textarea: true),
                TextInput::make('duration_days')->label('Durasi (hari)')->numeric()->minValue(1)->required(),
                TextInput::make('price_per_person')->label('Harga per orang')->numeric()->prefix('Rp')->required(),
                TextInput::make('max_participants')->label('Maks. peserta')->numeric()->minValue(1)->required(),
                Select::make('destinations')->label('Destinasi')->multiple()
                    ->relationship('destinations', 'slug')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                    ->preload(),
                Translatable::field('includes', 'Termasuk', textarea: true),
                Translatable::field('excludes', 'Tidak termasuk', textarea: true),
                Translatable::field('terms', 'Ketentuan', textarea: true),
                TextInput::make('cover')->label('Path foto sampul'),
            ])->columns(2);
    }
}
