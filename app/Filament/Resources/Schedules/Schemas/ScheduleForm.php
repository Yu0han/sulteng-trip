<?php

namespace App\Filament\Resources\Schedules\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('tour_package_id')
                    ->label('Paket tur')
                    ->relationship('tourPackage', 'slug')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->title)
                    ->required(),
                DatePicker::make('departure_date')->label('Tanggal berangkat')
                    ->required(),
                TextInput::make('quota')->label('Kuota')
                    ->required()
                    ->numeric(),
                TextInput::make('booked')->label('Sudah dipesan')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
