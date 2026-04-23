<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,
            PositionSeeder::class,
            TrainingTypeSeeder::class,
            EmployeeSeeder::class,
            TrainingRecordSeeder::class,
            PositionTrainingRequirementSeeder::class,
            BrigadeSeeder::class,
            RotationSeeder::class,
            MobilizationSeeder::class,
            CalendarEventSeeder::class,
            CalendarJournalSeeder::class,
        ]);
    }
}