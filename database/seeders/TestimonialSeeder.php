<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'customer_name' => 'Sarah Lindqvist',
                'role' => 'Homeowner · Green Hills',
                'quote' => 'The deep clean was unmistakable — every shelf, every window track, every corner. Our home felt like a different place when we walked back in. The regular cleaning since has kept it that way.',
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Michael Zhao',
                'role' => 'New Resident · Central District',
                'quote' => 'Move-in day is chaos enough. We arrived to a flat that was genuinely clean — kitchen, bathroom, everywhere. It was one less stress on the biggest day of the move, and we felt immediately at home.',
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Priya Raman',
                'role' => 'Homeowner · Northside Suburbs',
                'quote' => 'Our air conditioner cooled more slowly every summer, and the smell was bothering us. The maintenance visit fixed both, and the explanation was so clear we finally understood what to do. Booked again before next season.',
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Daniel Ferreira',
                'role' => 'Landlord · Old Town',
                'quote' => 'As a landlord I deal with a fair share of repair requests. The plumbing team found and fixed a leak two others had missed during a viewing. Prompt, tidy, and honest about every step.',
                'is_featured' => false,
            ],
            [
                'customer_name' => 'Emma Whitfield',
                'role' => 'Homeowner · Sunnyvale Heights',
                'quote' => 'We booked a garden refresh two days before our daughter\u2019s celebration. The team turned an overgrown yard into something we were proud to host in. It genuinely looked cared-for, not just cut.',
                'is_featured' => false,
            ],
            [
                'customer_name' => 'Tom Bakker',
                'role' => 'Homeowner · Riverside District',
                'quote' => 'A whole day of the little things — hinges, seals, patches, fittings — and suddenly the house feels newer. The report at the end was a touch that made everything feel professional and considered.',
                'is_featured' => false,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
