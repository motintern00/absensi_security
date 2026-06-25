<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

DB::statement('SET FOREIGN_KEY_CHECKS=0');

$tables = ['attendances', 'employees', 'securities', 'shifts', 'departments'];

foreach ($tables as $table) {
    if (Schema::hasTable($table)) {
        Schema::drop($table);
        echo "Dropped: {$table}\n";
    }
}

DB::table('migrations')
    ->whereIn('migration', [
        '2024_01_01_000001_create_departments_table',
        '2024_01_01_000002_create_employees_table',
        '2024_01_01_000003_create_shifts_table',
        '2024_01_01_000004_create_attendances_table',
    ])
    ->delete();

DB::statement('SET FOREIGN_KEY_CHECKS=1');

Artisan::call('migrate', ['--force' => true]);
echo Artisan::output();

Artisan::call('db:seed', ['--force' => true]);
echo Artisan::output();

echo "Setup selesai!\n";
