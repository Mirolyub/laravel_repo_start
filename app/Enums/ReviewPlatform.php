<?php

namespace App\Enums;

enum ReviewPlatform: string
{
    case Yandex    = 'yandex';
    case Gis2      = '2gis';
    case Vk        = 'vk';
    case Telegram  = 'telegram';

    public function label(): string
    {
        return match ($this) {
            self::Yandex   => 'Яндекс.Карты',
            self::Gis2     => '2ГИС',
            self::Vk       => 'ВКонтакте',
            self::Telegram => 'Telegram',
        };
    }

    public function short(): string
    {
        return match ($this) {
            self::Yandex   => 'Яндекс',
            self::Gis2     => '2ГИС',
            self::Vk       => 'VK',
            self::Telegram => 'TG',
        };
    }
}