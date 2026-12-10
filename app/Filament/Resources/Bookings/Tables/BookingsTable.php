<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('code')->label('Kode')->searchable()->copyable(),
                TextColumn::make('schedule.tourPackage.title')->label('Paket'),
                TextColumn::make('schedule.departure_date')->label('Berangkat')->date('d M Y'),
                TextColumn::make('customer_name')->label('Pemesan')->searchable(),
                TextColumn::make('participants')->label('Peserta'),
                TextColumn::make('total_amount')->label('Total')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                    Booking::STATUS_PAID => 'success',
                    Booking::STATUS_PENDING => 'warning',
                    default => 'danger',
                }),
                TextColumn::make('created_at')->label('Dibuat')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    Booking::STATUS_PENDING => 'Menunggu pembayaran',
                    Booking::STATUS_PAID => 'Lunas',
                    Booking::STATUS_EXPIRED => 'Kedaluwarsa',
                    Booking::STATUS_FAILED => 'Gagal',
                    Booking::STATUS_CANCELLED => 'Dibatalkan',
                ]),
            ])
            ->recordActions([EditAction::make()]);
    }
}
