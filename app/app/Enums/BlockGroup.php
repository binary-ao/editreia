<?php

namespace App\Enums;

enum BlockGroup: string
{
    case Areas = 'areas';
    case Values = 'values';
    case Differentials = 'differentials';
    case Process = 'process';
    case Credentials = 'credentials';
    case Stats = 'stats';

    public function label(): string
    {
        return match ($this) {
            self::Areas => 'Áreas de actuação',
            self::Values => 'Valores',
            self::Differentials => 'Diferenciais competitivos',
            self::Process => 'Como trabalhamos',
            self::Credentials => 'Credenciais e alvarás',
            self::Stats => 'Indicadores',
        };
    }

    /** @return array<string, string> valor => etiqueta */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}
