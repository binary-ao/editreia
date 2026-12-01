<?php

use App\Models\Media;
use App\Support\Settings;

if (! function_exists('setting')) {
    /**
     * Lê uma configuração do site (tabela site_settings, em cache).
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($key, $default);
    }
}

if (! function_exists('setting_media')) {
    /**
     * Ficheiro da biblioteca de media guardado numa configuração (ex.: home.hero_image).
     */
    function setting_media(string $key): ?Media
    {
        return app(Settings::class)->media($key);
    }
}

if (! function_exists('lines_to_array')) {
    /**
     * Converte texto "uma linha por item" num array limpo.
     *
     * @return array<int, string>
     */
    function lines_to_array(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim(ltrim(trim($line), "-•*· \t")))
            ->filter()
            ->values()
            ->all();
    }
}

if (! function_exists('phone_href')) {
    /** Número de telefone para links tel: / wa.me (só dígitos e +). */
    function phone_href(?string $phone): string
    {
        return preg_replace('/[^\d+]/', '', (string) $phone);
    }
}

if (! function_exists('media_url')) {
    /**
     * URL pública de um ficheiro da biblioteca de media, com fallback.
     */
    function media_url(?Media $media, string $variant = 'original', ?string $fallback = null): ?string
    {
        if ($media) {
            return $media->url($variant);
        }

        return $fallback ? asset($fallback) : null;
    }
}
