<?php

namespace Database\Seeders;

use App\Models\ServiceArea;
use Illuminate\Database\Seeder;

class ServiceAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            [
                'name' => 'Central District',
                'slug' => 'central-district',
                'description' => 'Our home base and fastest-response area. Most requests in the Central District can be scheduled within a few days.',
                'is_active' => true,
            ],
            [
                'name' => 'Green Hills',
                'slug' => 'green-hills',
                'description' => 'Family homes and gardens across Green Hills, covered on every regular service route.',
                'is_active' => true,
            ],
            [
                'name' => 'Riverside District',
                'slug' => 'riverside-district',
                'description' => 'Homes along the river, including older two-storey properties that benefit from our maintenance days.',
                'is_active' => true,
            ],
            [
                'name' => 'Old Town',
                'slug' => 'old-town',
                'description' => 'Classic homes and apartments in Old Town, where care and older plumbing and fixtures are common companions.',
                'is_active' => true,
            ],
            [
                'name' => 'Northside Suburbs',
                'slug' => 'northside-suburbs',
                'description' => 'Quiet suburban streets where we run weekly cleaning and seasonal garden routes.',
                'is_active' => true,
            ],
            [
                'name' => 'Harbor Point',
                'slug' => 'harbor-point',
                'description' => 'Waterfront living from apartments to family houses, served for cleaning, maintenance, and repairs.',
                'is_active' => true,
            ],
            [
                'name' => 'Westfield',
                'slug' => 'westfield',
                'description' => 'Newer residential developments in Westfield, with regular request availability across all services.',
                'is_active' => true,
            ],
            [
                'name' => 'Sunnyvale Heights',
                'slug' => 'sunnyvale-heights',
                'description' => 'Leafy streets where garden and outdoor maintenance are especially popular alongside home cleaning.',
                'is_active' => true,
            ],
        ];

        foreach ($areas as $area) {
            ServiceArea::create($area);
        }
    }
}
