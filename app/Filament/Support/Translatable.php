<?php

namespace App\Filament\Support;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;

/**
 * Membuat input Bahasa Indonesia + Inggris untuk kolom JSON
 * yang dikelola spatie/laravel-translatable.
 */
class Translatable
{
    public const LOCALES = ['id' => 'Indonesia', 'en' => 'English'];

    public static function field(string $name, string $label, bool $textarea = false, bool $required = false): Fieldset
    {
        $inputs = [];
        foreach (self::LOCALES as $locale => $language) {
            $input = $textarea
                ? Textarea::make("{$name}.{$locale}")->rows(4)
                : TextInput::make("{$name}.{$locale}");
            $inputs[] = $input
                ->label($language)
                ->required($required && $locale === 'id');
        }

        return Fieldset::make($label)->schema($inputs)->columns(2)->columnSpanFull();
    }
}
