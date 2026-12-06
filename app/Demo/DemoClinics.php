<?php

namespace App\Demo;

use App\Enums\ApprovalMode;

class DemoClinics
{
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'belaya-usadba',
                'name' => 'Стоматология «Белая усадьба»',
                'city' => 'Москва',
                'specialization' => 'Стоматология',
                'approval_mode' => ApprovalMode::Manual,
                'manager' => 'Ирина К.',
                'tariff' => 'Под ключ',
                'rating' => 4.8,
                'rating_delta_30' => 0.2,
                'reviews_total' => 128,
                'reviews_new' => 5,
                'posts_remaining' => 12,
                'risk' => false,
            ],
            [
                'id' => 2,
                'slug' => 'lumiere',
                'name' => 'Косметология «Lumière»',
                'city' => 'Санкт-Петербург',
                'specialization' => 'Косметология',
                'approval_mode' => ApprovalMode::Hybrid,
                'manager' => 'Дмитрий П.',
                'tariff' => 'Старт',
                'rating' => 4.6,
                'rating_delta_30' => 0.0,
                'reviews_total' => 64,
                'reviews_new' => 2,
                'posts_remaining' => 4,
                'risk' => false,
            ],
            [
                'id' => 3,
                'slug' => 'medstyle',
                'name' => 'Клиника эстетической медицины и стоматологии «МедСтиль Премиум»',
                'city' => 'Казань',
                'specialization' => 'Смешанная',
                'approval_mode' => ApprovalMode::Auto,
                'manager' => 'Ольга С.',
                'tariff' => 'Старт',
                'rating' => 4.2,
                'rating_delta_30' => -0.1,
                'reviews_total' => 37,
                'reviews_new' => 9,
                'posts_remaining' => 0,
                'risk' => true,
            ],
        ];
    }

    public static function find(int $id): ?array
    {
        return collect(self::all())->firstWhere('id', $id);
    }
}