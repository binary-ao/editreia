<?php

namespace App\Enums;

enum MessageType: string
{
    case Contact = 'contacto';
    case Quote = 'orcamento';
    case Info = 'informacao';

    public function label(): string
    {
        return match ($this) {
            self::Contact => 'Contacto',
            self::Quote => 'Pedido de orçamento',
            self::Info => 'Pedido de informação',
        };
    }

    /** @return array<string, string> valor => etiqueta */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}
