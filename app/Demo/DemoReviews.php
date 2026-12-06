<?php

namespace App\Demo;

use App\Enums\ReviewPlatform;
use App\Enums\ReviewStatus;
use Carbon\Carbon;

class DemoReviews
{
    public static function all(): array
    {
        $now = Carbon::now();
        return [
            [
                'id' => 101,
                'clinic_id' => 1,
                'author' => 'Елена М.',
                'platform' => ReviewPlatform::Yandex,
                'rating' => 5,
                'text' => 'Очень довольна результатом. Врач всё объяснил, цены прозрачные. Обязательно вернусь.',
                'date' => $now->copy()->subDays(2),
                'status' => ReviewStatus::OnApproval,
                'sla_deadline' => $now->copy()->addHours(14),
                'proposed_reply' => 'Елена, спасибо за тёплые слова! Передадим их вашему врачу. Будем рады видеть вас снова.',
                'answered' => false,
            ],
            [
                'id' => 102,
                'clinic_id' => 1,
                'author' => 'Андрей',
                'platform' => ReviewPlatform::Gis2,
                'rating' => 2,
                'text' => 'Пришёл по записи, а ждал 40 минут. Врач торопился, толком ничего не объяснил.',
                'date' => $now->copy()->subDays(1),
                'status' => ReviewStatus::Overdue,
                'sla_deadline' => $now->copy()->subHours(3),
                'proposed_reply' => 'Андрей, приносим извинения за ожидание. Нам важно разобраться — свяжитесь с нами по телефону +7 900 000-00-00, разберём ситуацию лично.',
                'answered' => false,
            ],
            [
                'id' => 103,
                'clinic_id' => 1,
                'author' => 'Мария',
                'platform' => ReviewPlatform::Yandex,
                'rating' => 4,
                'text' => 'Хорошая клиника, приятный персонал. Немного смутила навигация по этажам, но в целом всё отлично.',
                'date' => $now->copy()->subDays(5),
                'status' => ReviewStatus::Answered,
                'sla_deadline' => $now->copy()->subDays(4),
                'proposed_reply' => 'Мария, благодарим за отзыв! Учтём замечание по навигации.',
                'answered' => true,
            ],
            [
                'id' => 104,
                'clinic_id' => 2,
                'author' => 'Ольга',
                'platform' => ReviewPlatform::Vk,
                'rating' => 5,
                'text' => 'Прошла курс у косметолога — кожа преобразилась. Очень деликатный подход.',
                'date' => $now->copy()->subHours(20),
                'status' => ReviewStatus::New,
                'sla_deadline' => $now->copy()->addHours(22),
                'proposed_reply' => null,
                'answered' => false,
            ],
            [
                'id' => 105,
                'clinic_id' => 3,
                'author' => 'Виктор',
                'platform' => ReviewPlatform::Gis2,
                'rating' => 1,
                'text' => 'Перепутали время приёма, пришлось перезаписываться. Очень неудобно.',
                'date' => $now->copy()->subDays(3),
                'status' => ReviewStatus::InProgress,
                'sla_deadline' => $now->copy()->addHours(6),
                'proposed_reply' => 'Виктор, приносим извинения за неудобство. Администратор свяжется с вами в течение дня, чтобы согласовать удобное время.',
                'answered' => false,
            ],
        ];
    }

    public static function forClinic(?int $clinicId = null): array
    {
        return collect(self::all())
            ->when($clinicId, fn($c) => $c->where('clinic_id', $clinicId))
            ->values()->all();
    }
}