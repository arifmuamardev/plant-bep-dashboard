<?php

namespace Database\Seeders;

use App\Models\Plant;
use App\Models\Location;
use Illuminate\Database\Seeder;

class PlantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $chamberA = Location::where('name', 'Demo Chamber A')->first();
        $chamberB = Location::where('name', 'Demo Chamber B')->first();

        $plants = [
            [
                'species' => 'Tomat Cherry',
                'age' => 3,
                'condition' => 'excellent',
                'electrode_position' => 'Batang utama, 25cm dari tanah',
                'position' => 'Greenhouse A, Baris 1',
                'location_id' => $chamberB?->id,
            ],
            [
                'species' => 'Cabai Rawit',
                'age' => 2,
                'condition' => 'good',
                'electrode_position' => 'Batang utama, 20cm dari tanah',
                'position' => 'Greenhouse A, Baris 2',
                'location_id' => $chamberB?->id,
            ],
            [
                'species' => 'Selada Hijau',
                'age' => 1,
                'condition' => 'excellent',
                'electrode_position' => 'Daun utama',
                'position' => 'Greenhouse B, Baris 1',
                'location_id' => $chamberA?->id,
            ],
            [
                'species' => 'Bayam Merah',
                'age' => 1,
                'condition' => 'good',
                'electrode_position' => 'Batang tengah',
                'position' => 'Greenhouse B, Baris 2',
                'location_id' => $chamberA?->id,
            ],
            [
                'species' => 'Kangkung Darat',
                'age' => 2,
                'condition' => 'fair',
                'electrode_position' => 'Batang utama, 15cm dari tanah',
                'position' => 'Greenhouse C, Baris 1',
                'location_id' => $chamberB?->id,
            ],
        ];

        foreach ($plants as $plant) {
            Plant::updateOrCreate(
                ['species' => $plant['species'], 'position' => $plant['position']],
                $plant
            );
        }
    }
}
