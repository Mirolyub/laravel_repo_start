<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearAll extends Command
{
    protected $signature = 'app:clear-all';
    protected $description = 'Очищает все кэши: config, route, view, cache, event, optimize';

    public function handle(): int
    {
        $this->call('optimize:clear');
        $this->call('config:clear');
        $this->call('route:clear');
        $this->call('view:clear');
        $this->call('cache:clear');
        $this->call('event:clear');
        $this->info('✅ Все кэши очищены.');
        return self::SUCCESS;
    }
}