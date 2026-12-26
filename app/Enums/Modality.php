<?php

namespace App\Enums;

enum Modality: string
{
    case CT = 'CT';
    case MR = 'MR';
    case DX = 'DX';
    case RF = 'RF';
    case MG = 'MG';
    case US = 'US';

    public function label(): string
    {
        return match ($this) {
            self::CT => 'CT',
            self::MR => 'MRI',
            self::DX => '一般撮影',
            self::RF => 'X線透視',
            self::MG => 'マンモグラフィ',
            self::US => '超音波',
        };
    }
}
