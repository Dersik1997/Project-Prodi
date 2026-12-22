<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use PDO;
use Throwable;

class SetupMysqlCommand extends Command
{
    protected $signature = 'prodi:setup-mysql {--host=127.0.0.1} {--port=3307} {--database=prodi_ti_ummi} {--username=root} {--password=}';

    protected $description = 'Buat database MySQL Prodi TI UMMI otomatis lalu jalankan migrasi & seeder';

    public function handle(): int
    {
        $host = $this->option('host');
        $port = $this->option('port');
        $database = preg_replace('/[^A-Za-z0-9_]/', '', (string) $this->option('database'));
        $username = $this->option('username');
        $password = (string) $this->option('password');

        try {
            $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            $this->info("Database MySQL `{$database}` siap digunakan di {$host}:{$port}.");
        } catch (Throwable $e) {
            $this->error("Gagal terhubung ke MySQL ({$host}:{$port}): " . $e->getMessage());
            $this->line('Pastikan service MySQL di Laragon sudah dijalankan terlebih dahulu.');

            return self::FAILURE;
        }

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.host' => $host,
            'database.connections.mysql.port' => $port,
            'database.connections.mysql.database' => $database,
            'database.connections.mysql.username' => $username,
            'database.connections.mysql.password' => $password,
        ]);

        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true], $this->output);
        $this->info('Migrasi dan data awal Prodi Teknik Informatika UMMI berhasil dipasang ke MySQL!');

        return self::SUCCESS;
    }
}
