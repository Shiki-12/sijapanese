<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class MigrateSqliteToMysql extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sijapanese:migrate-mysql {--fresh : Jalankan migrate:fresh di MySQL sebelum copy data} {--switch-env : Otomatis ubah DB_CONNECTION di .env menjadi mysql}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrasikan seluruh database SIJapanese dari SQLite ke MySQL / Laragon tanpa kehilangan data';

    /**
     * Tables to migrate in dependency order.
     */
    protected array $tables = [
        'users',
        'materi_levels',
        'materi_lessons',
        'lesson_quests',
        'minigame_configs',
        'minigame_questions',
        'student_assessments',
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('====================================================');
        $this->info('  SIJapanese: Migrasi Database SQLite -> MySQL/Laragon');
        $this->info('====================================================');

        // 1. Verifikasi koneksi SQLite asal
        $sqlitePath = database_path('database.sqlite');
        if (! file_exists($sqlitePath)) {
            $this->error("File SQLite tidak ditemukan di: {$sqlitePath}");

            return Command::FAILURE;
        }

        $this->line("Sumber Data: SQLite ({$sqlitePath})");

        // Konfigurasi koneksi sementara untuk SQLite dan MySQL
        Config::set('database.connections.sqlite_source', [
            'driver' => 'sqlite',
            'database' => $sqlitePath,
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]);

        $mysqlDb = config('database.connections.mysql.database', 'sijapanese');
        $mysqlHost = config('database.connections.mysql.host', '127.0.0.1');
        $mysqlPort = config('database.connections.mysql.port', '3306');
        $mysqlUser = config('database.connections.mysql.username', 'root');

        $this->line("Target Database: MySQL {$mysqlUser}@{$mysqlHost}:{$mysqlPort}/{$mysqlDb}");

        // 2. Tes koneksi MySQL
        try {
            DB::connection('mysql')->getPdo();
            $this->info('✓ Koneksi ke server MySQL berhasil!');
        } catch (Throwable $e) {
            $this->error('Gagal terhubung ke MySQL: '.$e->getMessage());
            $this->line("\nTips untuk Laragon / MySQL:");
            $this->line("1. Pastikan servis MySQL / MariaDB di Laragon sudah dinyalakan (klik 'Start All').");
            $this->line("2. Pastikan database '{$mysqlDb}' sudah dibuat di Laragon (klik Database / HeidiSQL -> Create new database '{$mysqlDb}').");
            $this->line('3. Pastikan konfigurasi DB_HOST, DB_PORT, DB_USERNAME di .env sudah sesuai.');

            return Command::FAILURE;
        }

        // 3. Jalankan Migrasi Skema di MySQL
        $this->newLine();
        $this->info('Langkah 1: Menyiapkan tabel & struktur skema di MySQL...');
        try {
            $migrateOption = $this->option('fresh') ? 'migrate:fresh' : 'migrate';
            $this->call($migrateOption, [
                '--database' => 'mysql',
                '--force' => true,
            ]);
            $this->info('✓ Skema tabel MySQL siap.');
        } catch (Throwable $e) {
            $this->error('Gagal menjalankan migrasi skema: '.$e->getMessage());

            return Command::FAILURE;
        }

        // 4. Salin Data dari SQLite ke MySQL
        $this->newLine();
        $this->info('Langkah 2: Menyalin data tabel dari SQLite ke MySQL...');

        try {
            DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=0;');
        } catch (Throwable $e) {
            // Ignore if driver doesn't support statement
        }

        $summary = [];

        foreach ($this->tables as $table) {
            if (! Schema::connection('sqlite_source')->hasTable($table)) {
                $summary[] = [$table, 0, 'Dilewati (Tabel belum ada di SQLite)'];

                continue;
            }

            if (! Schema::connection('mysql')->hasTable($table)) {
                $summary[] = [$table, 0, 'Gagal (Tabel tidak ditemukan di MySQL)'];

                continue;
            }

            try {
                // Ambil data dari SQLite
                $rows = DB::connection('sqlite_source')->table($table)->get();
                $count = $rows->count();

                if ($count > 0) {
                    // Kosongkan tabel target di MySQL agar tidak duplikat
                    DB::connection('mysql')->table($table)->truncate();

                    // Insert dalam chunk agar efisien
                    $chunks = array_chunk($rows->map(fn ($r) => (array) $r)->toArray(), 100);
                    foreach ($chunks as $chunk) {
                        DB::connection('mysql')->table($table)->insert($chunk);
                    }

                    $summary[] = [$table, $count, '✓ Sukses disalin'];
                } else {
                    $summary[] = [$table, 0, '- Kosong (0 baris)'];
                }
            } catch (Throwable $e) {
                $summary[] = [$table, 0, 'Error: '.$e->getMessage()];
            }
        }

        try {
            DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=1;');
        } catch (Throwable $e) {
            // Ignore
        }

        $this->table(['Tabel', 'Jumlah Baris', 'Status'], $summary);

        // 5. Opsi Update .env
        $this->newLine();
        if ($this->option('switch-env')) {
            $this->switchEnvToMysql();
        } else {
            $this->line('Data berhasil dipindahkan ke MySQL.');
            $this->info('Untuk beralih menggunakan MySQL, ubah baris berikut di file .env Anda:');
            $this->comment('DB_CONNECTION=mysql');
            $this->comment('DB_HOST=127.0.0.1');
            $this->comment('DB_PORT=3306');
            $this->comment("DB_DATABASE={$mysqlDb}");
            $this->comment("DB_USERNAME={$mysqlUser}");
            $this->comment('DB_PASSWORD=');
            $this->line("\nAtau jalankan kembali dengan flag --switch-env untuk ubah otomatis:");
            $this->comment('php artisan sijapanese:migrate-mysql --switch-env');
        }

        $this->newLine();
        $this->info('====================================================');
        $this->info('  Migrasi selesai dengan sukses!');
        $this->info('====================================================');

        return Command::SUCCESS;
    }

    /**
     * Switch DB_CONNECTION in .env file to mysql.
     */
    protected function switchEnvToMysql(): void
    {
        $envPath = base_path('.env');
        if (! file_exists($envPath)) {
            $this->warn('File .env tidak ditemukan.');

            return;
        }

        $envContent = file_get_contents($envPath);
        $newContent = preg_replace('/^DB_CONNECTION=.*$/m', 'DB_CONNECTION=mysql', $envContent);

        if ($newContent !== $envContent) {
            file_put_contents($envPath, $newContent);
            $this->info('✓ File .env berhasil diperbarui: DB_CONNECTION=mysql');
        } else {
            $this->line('DB_CONNECTION di .env sudah bernilai mysql.');
        }
    }
}
