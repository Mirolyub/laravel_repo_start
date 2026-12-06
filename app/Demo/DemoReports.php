<?php
// app/Demo/DemoReports.php
namespace App\Demo;

use Carbon\Carbon;

class DemoReports
{
    public static function all(): array
    {
        $now = Carbon::now();
        return [
            ['id'=>401,'clinic_id'=>1,'period'=>'Неделя 5–11 ноября 2026','status'=>'sent','date'=>$now->copy()->subDays(3),'rating'=>4.8,'reviews'=>12,'answers'=>11],
            ['id'=>402,'clinic_id'=>1,'period'=>'Неделя 29 окт – 4 ноя 2026','status'=>'sent','date'=>$now->copy()->subDays(10),'rating'=>4.7,'reviews'=>9,'answers'=>9],
            ['id'=>403,'clinic_id'=>2,'period'=>'Неделя 5–11 ноября 2026','status'=>'draft','date'=>$now->copy()->subDays(1),'rating'=>4.6,'reviews'=>4,'answers'=>4],
        ];
    }
}