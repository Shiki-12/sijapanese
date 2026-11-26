<?php

/**
 * SIJapanese: Standalone SQLite to MySQL Migration Script
 * Digunakan untuk menyalin data dari SQLite ke MySQL / Laragon
 * Jalankan: php database/sqlite_to_mysql.php
 */

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Console\Output\ConsoleOutput;

echo "Menjalankan migrasi SIJapanese SQLite ke MySQL...\n";
$exitCode = Artisan::call('sijapanese:migrate-mysql', [], new ConsoleOutput);
exit($exitCode);
