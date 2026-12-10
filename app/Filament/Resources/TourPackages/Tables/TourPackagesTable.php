<?php

namespace App\Filament\Resources\TourPackages\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TourPackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Paket')->searchable(),
                TextColumn::make('duration_days')->label('Durasi')->suffix(' hari'),
                TextColumn::make('price_per_person')->label('Harga/orang')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('schedules_count')->label('Jadwal')->counts('schedules'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->recordActions([EditAction::make()]);
    }
}
