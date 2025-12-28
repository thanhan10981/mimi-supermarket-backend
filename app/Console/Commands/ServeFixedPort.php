<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ServeFixedPort extends Command
{
    protected $signature = 'serve:fixed';
    protected $description = 'Run Laravel on fixed internal port';

    public function handle()
    {
        $host = '127.0.0.1';
        $port = 8003;

        $this->info("🚀 Laravel running at http://{$host}:{$port}");

        passthru("php artisan serve --host={$host} --port={$port}");
    }
}
