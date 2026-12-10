<?php

namespace App\Support;

/**
 * Bahasa Indonesia ada di URL tanpa awalan (/destinasi),
 * bahasa Inggris memakai awalan /en (/en/destinasi).
 */
class Locale
{
    public static function route(string $name, mixed $parameters = []): string
    {
        $name = app()->getLocale() === 'en' ? "en.{$name}" : $name;

        return route($name, $parameters);
    }

    public static function switchUrl(string $to): string
    {
        $path = trim(request()->path(), '/');
        $path = preg_replace('#^en(/|$)#', '', $path);
        $path = $to === 'en' ? trim("en/{$path}", '/') : $path;
        $query = request()->getQueryString();

        return url($path === '' ? '/' : $path).($query ? "?{$query}" : '');
    }

    public static function rupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
