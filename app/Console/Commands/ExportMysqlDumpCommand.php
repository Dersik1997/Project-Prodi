<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExportMysqlDumpCommand extends Command
{
    protected $signature = 'prodi:export-sql {--path=database/prodi_ti_ummi.sql}';

    protected $description = 'Ekspor data awal Prodi TI UMMI ke file SQL kompatibel MySQL/MariaDB';

    public function handle(): int
    {
        $tables = [
            'users',
            'prodi_profiles',
            'hero_slides',
            'lecturers',
            'programs',
            'curriculums',
            'researches',
            'events',
            'categories',
            'posts',
            'post_comments',
            'facilities',
            'alumni_profiles',
            'documents',
            'tuition_packages',
            'faqs',
            'contact_messages',
            'admission_inquiries',
            'activity_logs',
        ];

        $sql = "-- ==========================================================================\n";
        $sql .= "-- SQL Data Export: Sistem Informasi Program Studi Teknik Informatika UMMI\n";
        $sql .= "-- Catatan: Jalankan `php artisan migrate` terlebih dahulu pada MySQL,\n";
        $sql .= "-- atau gunakan perintah otomatis: `php artisan prodi:setup-mysql`\n";
        $sql .= "-- ==========================================================================\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $rows = DB::table($table)->get();
            $sql .= "-- Data tabel `{$table}` ({$rows->count()} baris)\n";
            $sql .= "TRUNCATE TABLE `{$table}`;\n";

            foreach ($rows as $row) {
                $arr = (array) $row;
                $cols = implode(', ', array_map(fn ($c) => "`{$c}`", array_keys($arr)));
                $vals = implode(', ', array_map(function ($v) {
                    if ($v === null) {
                        return 'NULL';
                    }
                    if (is_int($v) || is_float($v)) {
                        return (string) $v;
                    }

                    return "'" . str_replace(["\\", "'", "\r", "\n"], ["\\\\", "\\'", "\\r", "\\n"], (string) $v) . "'";
                }, array_values($arr)));

                $sql .= "INSERT INTO `{$table}` ({$cols}) VALUES ({$vals});\n";
            }
            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $outPath = base_path($this->option('path'));
        File::put($outPath, $sql);
        $this->info("Berhasil mengekspor data SQL ke: {$outPath}");

        return self::SUCCESS;
    }
}
