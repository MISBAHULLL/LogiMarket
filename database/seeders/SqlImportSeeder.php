<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SqlImportSeeder extends Seeder
{
    public function run(): void
    {
        $sqlFile = database_path('databasepost.sql');
        
        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            DB::unprepared($sql);
            $this->command->info('SQL file imported successfully');
        } else {
            $this->command->error('SQL file not found');
        }
    }
}