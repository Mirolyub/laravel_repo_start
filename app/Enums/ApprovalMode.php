<?php
// app/Enums/ApprovalMode.php
namespace App\Enums;

enum ApprovalMode: string
{
    case Auto   = 'auto';
    case Manual = 'manual';
    case Hybrid = 'hybrid';

    public function label(): string
    {
        return match ($this) {
            self::Auto   => 'Автоматически',
            self::Manual => 'Ручное согласование',
            self::Hybrid => 'Гибрид',
        };
    }

    public function hint(): string
    {
        return match ($this) {
            self::Auto   => 'Публикуем сразу, вы видите результат в кабинете.',
            self::Manual => 'Каждый ответ и пост ждёт вашего согласования.',
            self::Hybrid => 'Негатив согласуем, позитив — автоматически.',
        };
    }
}