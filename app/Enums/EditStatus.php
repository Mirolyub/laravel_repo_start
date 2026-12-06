<?php
// app/Enums/EditStatus.php
namespace App\Enums;

enum EditStatus: string
{
    case New         = 'new';
    case InProgress  = 'in_progress';
    case OnReview    = 'on_review';
    case Done        = 'done';
    case Rejected    = 'rejected';
    case Overdue     = 'overdue';

    public function label(): string
    {
        return match ($this) {
            self::New        => 'Новая',
            self::InProgress => 'В работе',
            self::OnReview   => 'На проверке',
            self::Done       => 'Готово',
            self::Rejected   => 'Отклонена',
            self::Overdue    => 'Просрочена',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::New, self::InProgress => 'info',
            self::OnReview              => 'warning',
            self::Done                  => 'success',
            self::Rejected              => 'neutral',
            self::Overdue               => 'danger',
        };
    }
}