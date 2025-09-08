<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        Service::create([
            'name' => 'Motor Insurance',
            'description' => 'Covers vehicles against accidents, theft, and damages.'
        ]);

        Service::create([
            'name' => 'Home Insurance',
            'description' => 'Protects houses and property against fire, theft, and natural disasters.'
        ]);

        Service::create([
            'name' => 'Travel Insurance',
            'description' => 'Provides cover for medical emergencies, trip cancellations, and lost luggage during travel.'
        ]);

        Service::create([
            'name' => 'Marine Insurance',
            'description' => 'Covers ships, cargo, and transport-related risks over water.'
        ]);

        Service::create([
            'name' => 'Business Insurance',
            'description' => 'Protects businesses against losses due to risks like fire, theft, or liability.'
        ]);

        Service::create([
            'name' => 'Burial Insurance',
            'description' => 'Provides financial support for funeral and burial expenses.'
        ]);
    }
}
