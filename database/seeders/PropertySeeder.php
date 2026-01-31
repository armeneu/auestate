<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = database_path('seeders/properties.csv');
        
        if (!File::exists($csvFile)) {
            $this->command->error("CSV file not found: {$csvFile}");
            return;
        }
        
        $csvData = array_map('str_getcsv', file($csvFile));
        $headers = array_shift($csvData);
        
        foreach ($csvData as $row) {
            if (count($row) !== count($headers)) {
                continue;
            }
            
            $data = array_combine($headers, $row);
            
            DB::table('properties')->insert([
                'name' => $data['Name'],
                'price' => (int) $data['Price'],
                'bedrooms' => (int) $data['Bedrooms'],
                'bathrooms' => (int) $data['Bathrooms'],
                'storeys' => (int) $data['Storeys'],
                'garages' => (int) $data['Garages'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        $this->command->info('Properties seeded successfully.');
    }
}
