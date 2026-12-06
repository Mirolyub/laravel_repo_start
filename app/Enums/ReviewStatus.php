<?php

namespace App\Enums;

enum ReviewStatus: string
{
    case New         = 'new';
    case InProgress  = 'in_progress';
    case OnApproval  = 'on_approval';
    case Answered    = 'answered';
    case Rejected    = 'rejected';
    case Overdue     = 'overdue';
    case Spam        = 'spam';

    public function label(): string
    {
        return match ($this) {
            self::New        => 'Новый',
            self::InProgress => 'В работе',
            self::OnApproval => 'На согласовании',
            self::Answered   => 'Отвечен',
            self::Rejected   => 'Отклонён',
            self::Overdue    => 'Просрочен',
            self::Spam       => 'Спам',
        };
    }

    /** CSS-цвет = суффикс токена из дизайн-системы. */
    public function tone(): string
    {
        return match ($this) {
            self::New        => 'info',
            self::InProgress => 'info',
            self::OnApproval => 'warning',
            self::Answered   => 'success',
            self::Rejected   => 'neutral',
            self::Overdue    => 'danger',
            self::Spam       => 'neutral',
        };
    }
}