<?php

namespace App\Demo;

use App\Enums\PostStatus;
use Carbon\Carbon;

class DemoPosts
{
    public static function all(): array
    {
        $now = Carbon::now();
        return [
            ['id'=>201,'clinic_id'=>1,'title'=>'Как выбрать зубную щётку','status'=>PostStatus::PendingClient,'date'=>$now->copy()->addDay(),'channel'=>'vk','preview'=>'Щётка с мягкой щетиной — не всегда лучший выбор...'],
            ['id'=>202,'clinic_id'=>1,'title'=>'Акция на чистку в марте','status'=>PostStatus::Scheduled,'date'=>$now->copy()->addDays(3),'channel'=>'vk','preview'=>'Профессиональная чистка — 4 900 ₽ до конца месяца.'],
            ['id'=>203,'clinic_id'=>1,'title'=>'Отзыв недели','status'=>PostStatus::Published,'date'=>$now->copy()->subDays(2),'channel'=>'telegram','preview'=>'Спасибо, Елена, за доверие!'],
            ['id'=>204,'clinic_id'=>2,'title'=>'Пилинг: мифы и реальность','status'=>PostStatus::Draft,'date'=>$now->copy()->addDays(1),'channel'=>'vk','preview'=>'Разбираем популярные мифы о химических пилингах...'],
            ['id'=>205,'clinic_id'=>3,'title'=>'Новая услуга — SMAS-лифтинг','status'=>PostStatus::PendingManager,'date'=>$now->copy()->addDays(4),'channel'=>'telegram','preview'=>'Рады объявить о запуске SMAS-лифтинга в нашей клинике.'],
        ];
    }

    public static function byStatus(): array
    {
        $cols = [];
        foreach (PostStatus::cases() as $case) {
            $cols[$case->value] = [
                'label' => $case->label(),
                'tone'  => $case->tone(),
                'items' => collect(self::all())->where('status', $case)->values()->all(),
            ];
        }
        return $cols;
    }
}