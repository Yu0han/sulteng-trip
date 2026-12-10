<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Support\Translatable;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Translatable::field('title', 'Judul', required: true),
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Select::make('category')->label('Kategori')->options([
                'transportasi' => 'Transportasi', 'kuliner' => 'Kuliner', 'tips' => 'Tips', 'budaya' => 'Budaya',
            ]),
            Translatable::field('excerpt', 'Cuplikan', textarea: true),
            Translatable::field('body', 'Isi artikel', textarea: true),
            TextInput::make('cover')->label('Path foto sampul'),
            DateTimePicker::make('published_at')->label('Terbit pada'),
        ])->columns(2);
    }
}
