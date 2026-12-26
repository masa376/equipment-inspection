<?php

namespace App\Enums;

enum InputType: string
{
    case Check = 'check';
    case Number = 'number';

    public function label(): string
    {
        return match ($this) {
            self::Check => 'チェック (OK / NG)',
            self::Number => '数値',
        };
    }
}
