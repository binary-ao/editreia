<?php

namespace App\Enums;

enum CategoryType: string
{
    case Project = 'project';
    case Service = 'service';
    case Gallery = 'gallery';

    public function label(): string
    {
        return match ($this) {
            self::Project => 'Projectos',
            self::Service => 'Serviços',
            self::Gallery => 'Galeria',
        };
    }

    /** @return array<string, string> valor => etiqueta */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}
