<?php
// app/Enums/LeadStatus.php
namespace App\Enums;

enum LeadStatus: string
{
    case New            = 'new';
    case Contacted      = 'contacted';
    case AuditInProgress= 'audit_in_progress';
    case AuditSent      = 'audit_sent';
    case Qualified      = 'qualified';
    case Converted      = 'converted';
    case Lost           = 'lost';
    case Spam           = 'spam';

    public function label(): string
    {
        return match ($this) {
            self::New             => 'Новый',
            self::Contacted       => 'Связались',
            self::AuditInProgress => 'Аудит в работе',
            self::AuditSent       => 'Аудит отправлен',
            self::Qualified       => 'Квалифицирован',
            self::Converted       => 'Конвертирован',
            self::Lost            => 'Потерян',
            self::Spam            => 'Спам',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::New             => 'info',
            self::Contacted,
            self::AuditInProgress => 'warning',
            self::AuditSent       => 'info',
            self::Qualified       => 'accent',
            self::Converted       => 'success',
            self::Lost            => 'neutral',
            self::Spam            => 'danger',
        };
    }
}