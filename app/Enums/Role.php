<?php

namespace App\Enums;

enum Role: string
{
    case ClientOwner    = 'client_owner';
    case ClientManager  = 'client_manager';
    case ClientStaff    = 'client_staff';
    case SuperAdmin     = 'super_admin';
    case Admin          = 'admin';
    case Sales          = 'sales';
    case Manager        = 'manager';
    case ContentManager = 'content_manager';
    case Moderator      = 'moderator';
    case Accountant     = 'accountant';
    case Support        = 'support';

    public function label(): string
    {
        return match ($this) {
            self::ClientOwner    => 'Владелец клиники',
            self::ClientManager  => 'Управляющий клиники',
            self::ClientStaff    => 'Сотрудник клиники',
            self::SuperAdmin     => 'Суперадмин',
            self::Admin          => 'Администратор',
            self::Sales          => 'Менеджер продаж',
            self::Manager        => 'Аккаунт-менеджер',
            self::ContentManager => 'Контент-менеджер',
            self::Moderator      => 'Модератор отзывов',
            self::Accountant     => 'Бухгалтер',
            self::Support        => 'Поддержка',
        };
    }

    public function isClient(): bool
    {
        return in_array($this, [self::ClientOwner, self::ClientManager, self::ClientStaff], true);
    }

    /** Куда редиректить после логина. */
    public function home(): string
    {
        return $this->isClient() ? '/cabinet' : '/admin';
    }

    /** @return array<int,string> */
    public static function clientValues(): array
    {
        return array_map(fn($c) => $c->value, [
            self::ClientOwner, self::ClientManager, self::ClientStaff,
        ]);
    }
}