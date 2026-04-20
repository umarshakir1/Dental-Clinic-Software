<?php

namespace Database\Seeders;

use App\Models\Disease;
use App\Models\Treatment;
use Illuminate\Database\Seeder;

class DiseaseAndTreatmentSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Dental Caries (Tooth Decay)',
                'category' => 'Restorative',
                'description' => 'Bacterial infection that causes tooth decay and cavities.',
                'treatments' => [
                    ['name' => 'Dental Filling',       'cost' => 120.00, 'duration_minutes' => 45],
                    ['name' => 'Root Canal Therapy',   'cost' => 800.00, 'duration_minutes' => 90],
                    ['name' => 'Tooth Extraction',     'cost' => 200.00, 'duration_minutes' => 30],
                ],
            ],
            [
                'name' => 'Periodontal Disease (Gum Disease)',
                'category' => 'Periodontal',
                'description' => 'Infection of the gums and supporting structures of teeth.',
                'treatments' => [
                    ['name' => 'Scaling & Root Planing', 'cost' => 300.00, 'duration_minutes' => 60],
                    ['name' => 'Gum Surgery',            'cost' => 1200.00, 'duration_minutes' => 120],
                    ['name' => 'Antibiotic Therapy',     'cost' => 80.00,  'duration_minutes' => 20],
                ],
            ],
            [
                'name' => 'Malocclusion',
                'category' => 'Orthodontic',
                'description' => 'Misalignment of teeth and/or jaws.',
                'treatments' => [
                    ['name' => 'Braces',              'cost' => 3500.00, 'duration_minutes' => 60],
                    ['name' => 'Invisalign',          'cost' => 4000.00, 'duration_minutes' => 45],
                    ['name' => 'Retainer',            'cost' => 400.00,  'duration_minutes' => 20],
                ],
            ],
            [
                'name' => 'Dental Abscess',
                'category' => 'Endodontic',
                'description' => 'Bacterial infection causing pus collection at tooth root.',
                'treatments' => [
                    ['name' => 'Abscess Drainage',    'cost' => 250.00, 'duration_minutes' => 30],
                    ['name' => 'Root Canal',          'cost' => 900.00, 'duration_minutes' => 90],
                    ['name' => 'Tooth Extraction',    'cost' => 200.00, 'duration_minutes' => 30],
                ],
            ],
            [
                'name' => 'Tooth Sensitivity',
                'category' => 'General',
                'description' => 'Pain or discomfort from hot/cold stimuli.',
                'treatments' => [
                    ['name' => 'Desensitizing Treatment', 'cost' => 100.00, 'duration_minutes' => 30],
                    ['name' => 'Fluoride Application',    'cost' => 60.00,  'duration_minutes' => 20],
                    ['name' => 'Dental Crown',            'cost' => 1100.00,'duration_minutes' => 60],
                ],
            ],
            [
                'name' => 'Oral Cancer',
                'category' => 'Oral Surgery',
                'description' => 'Malignant growth in any part of the mouth.',
                'treatments' => [
                    ['name' => 'Oral Cancer Screening', 'cost' => 80.00,   'duration_minutes' => 30],
                    ['name' => 'Biopsy',                'cost' => 400.00,  'duration_minutes' => 45],
                    ['name' => 'Surgical Removal',      'cost' => 2500.00, 'duration_minutes' => 120],
                ],
            ],
            [
                'name' => 'Cosmetic Issues',
                'category' => 'Cosmetic',
                'description' => 'Teeth discoloration, chips, or aesthetic concerns.',
                'treatments' => [
                    ['name' => 'Teeth Whitening',   'cost' => 350.00, 'duration_minutes' => 60],
                    ['name' => 'Dental Veneers',    'cost' => 900.00, 'duration_minutes' => 90],
                    ['name' => 'Dental Bonding',    'cost' => 250.00, 'duration_minutes' => 45],
                    ['name' => 'Dental Crown',      'cost' => 1100.00,'duration_minutes' => 60],
                ],
            ],
        ];

        foreach ($data as $item) {
            $disease = Disease::firstOrCreate(
                ['name' => $item['name']],
                ['category' => $item['category'], 'description' => $item['description']]
            );
            foreach ($item['treatments'] as $t) {
                Treatment::firstOrCreate(
                    ['name' => $t['name'], 'disease_id' => $disease->id],
                    ['cost' => $t['cost'], 'duration_minutes' => $t['duration_minutes']]
                );
            }
        }
    }
}
