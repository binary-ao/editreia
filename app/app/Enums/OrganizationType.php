<?php

namespace App\Enums;

enum OrganizationType: string
{
    case Client = 'client';
    case Partner = 'partner';

    public function label(): string
    {
        return match ($this) {
            self::Client => 'Cliente',
            self::Partner => 'Parceiro',
        };
    }

    /** @return array<string, string> valor => etiqueta */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}
