<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Rule;

class RuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Truncate existing rules to start fresh
        Rule::truncate();

        // 2. Read the JSON file
        $json = File::get(database_path('data/rules.json'));
        $data = json_decode($json, true);

        // 3. Insert into MongoDB
        foreach ($data as $item) {
            Rule::create($item);
        }

        $this->command->info('Rules seeded successfully from database/data/rules.json');
    }
}
