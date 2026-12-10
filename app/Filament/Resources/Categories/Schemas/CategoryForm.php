<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Filament\Support\Translatable;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Translatable::field('name', 'Nama kategori', required: true),
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            TextInput::make('icon')->label('Nama ikon'),
        ])->columns(2);
    }
}
