<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Harvest;
use App\Models\Fruit;
use Illuminate\Support\Str;
use Carbon\Carbon;

class HarvestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Harvest::truncate();

        $fruits = Fruit::all();

        if ($fruits->isEmpty()) {
            $this->command->error('⚠️ No fruits found. Please run FruitSeeder first.');
            return;
        }

        $this->command->info('====================================');
        $this->command->info('🌾 Creating harvest records...');
        $this->command->info('====================================');

        $totalHarvests = 0;

        foreach ($fruits as $fruit) {

            $this->command->info("📦 Processing fruit: {$fruit->id}");

            // Create 2–4 harvest records per fruit
            $harvestCount = rand(2,4);

            for ($i = 1; $i <= $harvestCount; $i++) {

                // Random harvest date within last 60 days
                $harvestDate = Carbon::now()->subDays(rand(1,60));

                Harvest::create([
                    'id' => (string) Str::uuid(),
                    'fruit_id' => $fruit->id,
                    'ripe_quantity' => rand(5,20),
                    'harvest_at' => $harvestDate,
                    'created_at' => $harvestDate,
                    'updated_at' => $harvestDate,
                ]);

                $totalHarvests++;
            }

            $this->command->info("   ✅ Created {$harvestCount} harvest records");
        }

        $this->command->info('====================================');
        $this->command->info("🌾 TOTAL HARVESTS CREATED: {$totalHarvests}");
        $this->command->info('====================================');
    }
}