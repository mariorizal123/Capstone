<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sqlPath = database_path('dataset_pentol_bakar_99.sql');
        if (!file_exists($sqlPath)) {
            return;
        }

        $pdo = DB::connection()->getPdo();
        $lines = file($sqlPath, FILE_IGNORE_NEW_LINES);
        $cleanLines = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '--')) {
                continue;
            }
            $cleanLines[] = $line;
        }
        $sql = implode("\n", $cleanLines);
        $statements = explode(";\n", $sql);
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '') {
                continue;
            }
            $pdo->exec($stmt);
        }
    }
}
