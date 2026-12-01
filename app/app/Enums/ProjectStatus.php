<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Completed = 'concluido';
    case InProgress = 'em_curso';
    case Design = 'estudo';

    public function label(): string
    {
        return match ($this) {
            self::Completed => 'Concluído',
            self::InProgress => 'Em curso',
            self::Design => 'Projecto / estudo',
        };
    }

    /** @return array<string, string> valor => etiqueta */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}
