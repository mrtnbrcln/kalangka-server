<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Harvest;
use App\Models\Waste;
use Illuminate\Support\Str;
use Carbon\Carbon;

class WasteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Waste::truncate();

        $harvests = Harvest::all();

        if ($harvests->isEmpty()) {
            $this->command->error('⚠️  No harvests found. Please run HarvestSeeder first.');
            return;
        }

        $this->command->info('====================================');
        $this->command->info('🗑️  Creating waste entries for ' . $harvests->count() . ' harvests...');
        $this->command->info('====================================');

        $totalWaste = 0;

        // Predefined possible reasons
        $reasons = [
            'overripe',
            'pest_damage',
            'disease',
            'physical_damage',
            'low_quality',
        ];

        foreach ($harvests as $harvest) {
            // Generate 1–2 waste entries per harvest
            $numWaste = rand(1, 2);

            for ($i = 0; $i < $numWaste; $i++) {
                $wasteQuantity = rand(1, 10); // Random quantity between 1–10
                $reason = $reasons[array_rand($reasons)];
                $reportedAt = Carbon::parse($harvest->harvest_at)
                    ->addHours(rand(0, 23))
                    ->addMinutes(rand(0, 59));

                Waste::create([
                    'id' => (string) Str::uuid(),
                    'harvest_id' => $harvest->id,
                    'waste_quantity' => $wasteQuantity,
                    'reason' => $reason,
                    'reported_at' => $reportedAt,
                    'created_at' => $reportedAt,
                    'updated_at' => $reportedAt,
                ]);

                $totalWaste++;
            }

            $this->command->info("   ✅ Created $numWaste waste entry(ies) for Harvest ID: {$harvest->id}");
        }

        $this->command->info('====================================');
        $this->command->info("🗑️  TOTAL WASTE ENTRIES CREATED: $totalWaste");
        $this->command->info('====================================');
    }
}