<?php
// app/Enums/PostStatus.php
namespace App\Enums;

enum PostStatus: string
{
    case Draft           = 'draft';
    case PendingClient   = 'pending_client';
    case PendingManager  = 'pending_manager';
    case Approved        = 'approved';
    case Scheduled       = 'scheduled';
    case Published       = 'published';
    case Failed          = 'failed';
    case Archived        = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft          => 'Черновик',
            self::PendingClient  => 'Ждёт клиента',
            self::PendingManager => 'Ждёт менеджера',
            self::Approved       => 'Одобрен',
            self::Scheduled      => 'Запланирован',
            self::Published      => 'Опубликован',
            self::Failed         => 'Ошибка',
            self::Archived       => 'Архив',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Draft, self::Archived     => 'neutral',
            self::PendingClient,
            self::PendingManager            => 'warning',
            self::Approved, self::Scheduled => 'info',
            self::Published                 => 'success',
            self::Failed                    => 'danger',
        };
    }
}