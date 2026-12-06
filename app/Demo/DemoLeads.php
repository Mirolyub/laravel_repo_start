<?php

namespace App\Demo;

use App\Enums\LeadStatus;

class DemoLeads
{
    public static function all(): array
    {
        return [
            ['id'=>301,'name'=>'Ирина Соколова','clinic'=>'Стоматология «Улыбка»','city'=>'Москва','phone'=>'+7 900 111-22-33','status'=>LeadStatus::New,'manager'=>null],
            ['id'=>302,'name'=>'Алексей Петров','clinic'=>'Косметология «Сияние»','city'=>'СПб','phone'=>'+7 900 222-33-44','status'=>LeadStatus::Contacted,'manager'=>'Ирина К.'],
            ['id'=>303,'name'=>'Наталья Кузнецова','clinic'=>'Клиника «Здоровье+»','city'=>'Казань','phone'=>'+7 900 333-44-55','status'=>LeadStatus::AuditInProgress,'manager'=>'Дмитрий П.'],
            ['id'=>304,'name'=>'Сергей Морозов','clinic'=>'Стоматология «ДенталПро»','city'=>'Екатеринбург','phone'=>'+7 900 444-55-66','status'=>LeadStatus::AuditSent,'manager'=>'Дмитрий П.'],
            ['id'=>305,'name'=>'Оксана Лебедева','clinic'=>'Центр эстетики «Образ»','city'=>'Москва','phone'=>'+7 900 555-66-77','status'=>LeadStatus::Qualified,'manager'=>'Ольга С.'],
            ['id'=>306,'name'=>'Тимур Ахметов','clinic'=>'Клиника «Медиан»','city'=>'Казань','phone'=>'+7 900 666-77-88','status'=>LeadStatus::Converted,'manager'=>'Ирина К.'],
            ['id'=>307,'name'=>'Анна Смирнова','clinic'=>'Салон «Красота»','city'=>'Новосибирск','phone'=>'+7 900 777-88-99','status'=>LeadStatus::Lost,'manager'=>'Ольга С.'],
        ];
    }

    public static function byStatus(): array
    {
        $cols = [];
        foreach (LeadStatus::cases() as $case) {
            $cols[$case->value] = [
                'label' => $case->label(),
                'tone'  => $case->tone(),
                'items' => collect(self::all())->where('status', $case)->values()->all(),
            ];
        }
        return $cols;
    }
}