<?php
// app/Demo/DemoInvoices.php
namespace App\Demo;

use Carbon\Carbon;

class DemoInvoices
{
    public static function all(): array
    {
        $now = Carbon::now();
        return [
            ['id'=>501,'clinic_id'=>1,'number'=>'INV-2026-031','amount'=>12000,'date'=>$now->copy()->subDays(15),'paid'=>true,'due'=>$now->copy()->subDays(5)],
            ['id'=>502,'clinic_id'=>2,'number'=>'INV-2026-032','amount'=>7000,'date'=>$now->copy()->subDays(5),'paid'=>false,'due'=>$now->copy()->addDays(2)],
            ['id'=>503,'clinic_id'=>3,'number'=>'INV-2026-030','amount'=>7000,'date'=>$now->copy()->subDays(30),'paid'=>false,'due'=>$now->copy()->subDays(10)],
        ];
    }
}