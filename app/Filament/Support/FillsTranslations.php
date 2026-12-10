<?php

namespace App\Filament\Support;

/**
 * Dipakai di halaman Edit: mengisi form dengan semua terjemahan,
 * bukan hanya teks untuk bahasa aktif.
 */
trait FillsTranslations
{
    protected function mutateFormDataBeforeFill(array $data): array
    {
        foreach ($this->getRecord()->getTranslatableAttributes() as $attribute) {
            $data[$attribute] = $this->getRecord()->getTranslations($attribute);
        }

        return $data;
    }
}
