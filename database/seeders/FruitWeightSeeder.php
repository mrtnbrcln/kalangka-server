<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Harvest;
use App\Models\FruitWeight;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FruitWeightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FruitWeight::truncate();

        $harvests = Harvest::all();

        if ($harvests->isEmpty()) {
            $this->command->error('⚠️  No harvests found. Please run HarvestSeeder first.');
            return;
        }

        $this->command->info('====================================');
        $this->command->info('🍏 Creating fruit weights for ' . $harvests->count() . ' harvests...');
        $this->command->info('====================================');

        $totalWeights = 0;
        $maxWeights = 50; // total samples we want
        $harvestCount = $harvests->count();

        foreach ($harvests as $index => $harvest) {
            // Calculate how many weights to create for this harvest
            // Evenly distribute remaining weights
            $remainingWeights = $maxWeights - $totalWeights;
            if ($remainingWeights <= 0) break;

            // Randomize a bit, 1–3 weights per harvest, but not exceeding remaining
            $numWeights = min(rand(1, 3), $remainingWeights);

            for ($i = 0; $i < $numWeights; $i++) {
                $weight = rand(100, 1000) / 100; // 1.00 to 10.00 kg
                $status = rand(1, 100) <= 80 ? 'local' : 'national'; // 80% local, 20% national
                $date = Carbon::parse($harvest->harvest_at)
                    ->addHours(rand(0, 23))
                    ->addMinutes(rand(0, 59));

                FruitWeight::create([
                    'id' => (string) Str::uuid(),
                    'harvest_id' => $harvest->id,
                    'weight' => $weight,
                    'status' => $status,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                $totalWeights++;
            }

            $this->command->info("   ✅ Created $numWeights weight(s) for Harvest ID: {$harvest->id}");
        }

        $this->command->info('====================================');
        $this->command->info("🍏 TOTAL FRUIT WEIGHTS CREATED: $totalWeights (max $maxWeights)");
        $this->command->info('====================================');
    }
}