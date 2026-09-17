<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $services = Service::pluck('id', 'slug');

        $projects = [
            [
                'title' => 'Deep Cleaning for a Family Home',
                'slug' => 'deep-cleaning-family-home',
                'service_id' => $services['deep-cleaning'],
                'location' => 'Green Hills',
                'summary' => 'A busy family of five wanted their home truly reset — every room, surface, and forgotten corner — after a long stretch of intense activity with little time for a proper clean.',
                'challenge' => 'The home had two young children and pets, which meant high-traffic floors, sticky kitchen surfaces, and build-up in places daily cleaning simply never reached. Family life had to continue while we worked, and the couple wanted an honest, thorough clean without disruption to their routine.',
                'solution' => 'We scheduled a full-day deep clean split across the living areas and bedrooms. Our team worked room by room with a detailed checklist, tackling cabinet interiors, appliance surfaces, baseboards, window tracks, and behind furniture — using family-safe products throughout.',
                'result' => 'Every room was restored to a clean, fresh baseline. The family walked in to dust-free shelves, sparkline kitchen surfaces, and visibly fresher air. They have since booked regular home cleaning to keep the reset in place.',
                'cover_image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2',
                'gallery' => [
                    'https://images.unsplash.com/photo-1581578731548-c64695cc6952',
                    'https://images.unsplash.com/photo-1584622650111-993a426fbf0a',
                    'https://images.unsplash.com/photo-1556911220-bff31c812dba',
                ],
                'is_featured' => true,
            ],
            [
                'title' => 'Move-in Preparation for a New Apartment',
                'slug' => 'move-in-preparation',
                'service_id' => $services['move-in-out-cleaning'],
                'location' => 'Central District',
                'summary' => 'A young couple moving into their first apartment wanted to start fresh — without spending their first weekend scrubbing the previous occupant\u2019s leftovers from the kitchen and bathroom.',
                'challenge' => 'The apartment had been empty for a while and carried dust, greasy cabinet interiors, and stained bathroom surfaces. The move-in date was fixed, which left a narrow window of just two days to complete the cleaning before the removal truck arrived.',
                'solution' => 'We scheduled a move-in deep clean for the day before the truck arrived and worked through the empty unit from top to bottom — cleaning every cabinet and closet, scrubbing the kitchen and bathrooms, polishing windows, and mopping every floor.',
                'result' => 'The couple stepped into a genuinely clean apartment on day one. With unpacking already enough work, their new home felt immediately theirs — fresh, bright, and ready for furniture.',
                'cover_image' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae',
                'gallery' => [
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267',
                    'https://images.unsplash.com/photo-1584622650111-993a426fbf0a',
                    'https://images.unsplash.com/photo-1484154218962-a197022b5858',
                ],
                'is_featured' => true,
            ],
            [
                'title' => 'Air Conditioner Maintenance for a Bungalow',
                'slug' => 'ac-maintenance-bungalow',
                'service_id' => $services['ac-maintenance'],
                'location' => 'Northside Suburbs',
                'summary' => 'A family of retirees felt their bedroom unit was cooling more slowly each summer and the air was beginning to smell stale. They wanted the unit serviced before the hot months returned.',
                'challenge' => 'The unit had not been serviced in over a year. Filters were clogged with fine dust, the drain line was partially blocked, and the airflow was noticeably reduced — issues that were pushing the small unit to work harder and quietly affecting indoor air quality.',
                'solution' => 'Our technician deep-cleaned the filters, cleared the drain line, cleaned the unit surfaces and grilles, checked thermostat settings, and ran a full cooling performance test. We also reviewed sensible seasonal usage with the family.',
                'result' => 'Cooling returned to a comfortable, consistent output, and the stale smell disappeared. The family now books a maintenance visit before every hot season and plans to keep the unit healthy for years to come.',
                'cover_image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e',
                'gallery' => [
                    'https://images.unsplash.com/photo-1581092160562-40aa08e78837',
                    'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158',
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c',
                ],
                'is_featured' => true,
            ],
            [
                'title' => 'Kitchen Plumbing Repair',
                'slug' => 'kitchen-plumbing-repair',
                'service_id' => $services['plumbing'],
                'location' => 'Old Town',
                'summary' => 'A slow, persistent leak under a kitchen sink had already softened the toe-kick panel of the cabinet. The homeowner wanted it diagnosed properly and fixed before it caused more damage.',
                'challenge' => 'The leak came from a corroded flexible hose joint buried behind groceries and cleaning supplies. Because it was intermittent, it was easy to miss and had been dripping onto the cabinet base over a period of weeks.',
                'solution' => 'We emptied and protected the cabinet workspace, isolated the water supply, replaced the worn hose and gaskets, cleaned the affected area, and checked the trap and neighboring connections. We then ran the water at full pressure to confirm dry joints.',
                'result' => 'The leak was completely stopped, and the homeowner gained a checklist of early warning signs for future plumbing checks. The cabinet base is now dry and monitored, with the issue no longer spreading.',
                'cover_image' => 'https://images.unsplash.com/photo-1607472586893-edb57bdc0e39',
                'gallery' => [
                    'https://images.unsplash.com/photo-1556911220-bff31c812dba',
                    'https://images.unsplash.com/photo-1504307651254-35680f356dfd',
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c',
                ],
                'is_featured' => false,
            ],
            [
                'title' => 'Garden Refresh for a Family Yard',
                'slug' => 'garden-refresh',
                'service_id' => $services['garden-maintenance'],
                'location' => 'Sunnyvale Heights',
                'summary' => 'A family preparing for a backyard celebration wanted their overgrown garden tidied within a week — a neat lawn, trimmed edges, cleared beds, and a swept patio.',
                'challenge' => 'The garden had been left alone through a busy season: grass well past comfortable, borders overtaken by weeds, and hedge growth crowding the patio. Time was tight with the event on a fixed date.',
                'solution' => 'We ran a focused two-visit plan. The first visit mowed, edged, and trimmed the framework of the garden; the second cleared the borders, refreshed mulch, swept the patio, and trimmed the hedge to a clean line just before the celebration.',
                'result' => 'The garden looked cared-for and ready for guests in time for the event. The family has since kept a regular garden maintenance rhythm to avoid the scramble before next summer.',
                'cover_image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b',
                'gallery' => [
                    'https://images.unsplash.com/photo-1558904541-efa843a96f01',
                    'https://images.unsplash.com/photo-1523348837708-15d4a09cfac2',
                    'https://images.unsplash.com/photo-1568605114967-8130f3a36994',
                ],
                'is_featured' => false,
            ],
            [
                'title' => 'Whole-home Maintenance Day',
                'slug' => 'whole-home-maintenance',
                'service_id' => $services['home-maintenance'],
                'location' => 'Riverside District',
                'summary' => 'A two-storey home had collected a long list of small irritations: squeaky hinges, a sticking front door, lifting shower sealant, and patches in the hallway. The owners wanted a single session to work through the list.',
                'challenge' => 'The list was long and varied — spanning joinery, sealant, wall finishes, and small fittings across two floors. The owners had accumulated the list over years and always found it hard to justify a specialist visit for each tiny task.',
                'solution' => 'We booked a full maintenance day and worked through the home in priority order: quieting doors and hinges, adjusting the sticking door, refreshing the shower sealant, patching and touching up the hallway walls, and tightening loose fittings and catches throughout.',
                'result' => 'The home feels tighter, quieter, and better cared-for. The owners received a simple report of everything fixed plus seasonal suggestions, and they now book an annual maintenance day to keep small issues from accumulating.',
                'cover_image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd',
                'gallery' => [
                    'https://images.unsplash.com/photo-1581092160562-40aa08e78837',
                    'https://images.unsplash.com/photo-1523413651479-597eb2da0ad6',
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267',
                ],
                'is_featured' => true,
            ],
        ];

        DB::transaction(function () use ($projects) {
            foreach ($projects as $project) {
                Project::create($project);
            }
        });
    }
}
