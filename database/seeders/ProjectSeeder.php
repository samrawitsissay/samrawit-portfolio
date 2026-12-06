<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'TAVLIQ / Café Management System',
                'category' => 'Web Applications',
                'description' => 'A restaurant management platform connecting ordering, POS operations, inventory and real-time kitchen workflows across web and mobile.',
                'technologies' => ['Laravel', 'Vue 3', 'Flutter', 'PostgreSQL'],
                'project_type' => 'FULL-STACK PLATFORM',
                'symbol' => 'T',
                'theme' => 'bg-coral/10',
                'image_path' => 'images/projects/tavliq.jpg',
                'github_url' => 'https://github.com/muluqen/cafe-system',
            ],
            [
                'name' => 'AI Adaptive Traffic Light System',
                'category' => 'AI & Machine Learning',
                'description' => 'A computer vision-based traffic system that detects vehicles and supports adaptive traffic-light timing.',
                'technologies' => ['Python', 'YOLOv8', 'OpenCV', 'Arduino'],
                'project_type' => 'COMPUTER VISION',
                'symbol' => 'AI',
                'theme' => 'bg-ink/5',
                'image_path' => 'images/projects/traffic.jpg',
                'github_url' => null,
            ],
            [
                'name' => 'Pi Parents Portal',
                'category' => 'Mobile Apps',
                'description' => 'A parent-focused mobile application developed as part of the Pi Parents Portal project at Softnet Solutions.',
                'technologies' => ['Flutter', 'Dart', 'REST APIs'],
                'project_type' => 'MOBILE APPLICATION',
                'symbol' => 'P',
                'theme' => 'bg-coral/10',
                'image_path' => 'images/projects/pi-parents.jpg',
                'github_url' => 'https://github.com/Softnet-PiParents-Org/Pi_MobileApp',
            ],
            [
                'name' => 'SIMS & AALSB Portals',
                'category' => 'Web Applications',
                'description' => 'Enterprise portal development and integration work completed during an engineering apprenticeship.',
                'technologies' => ['Spring Boot', 'Java', 'Docker'],
                'project_type' => 'ENTERPRISE SOFTWARE',
                'symbol' => 'S',
                'theme' => 'bg-coral/10',
                'image_path' => 'images/projects/sims.jpg',
                'github_url' => 'https://github.com/samrawitsissay/ITDB_SIMS_backend',
            ],
            [
                'name' => 'TriageSync',
                'category' => 'Backend & APIs',
                'description' => 'A Django REST-based workflow project focused on organizing and supporting triage-related processes.',
                'technologies' => ['Python', 'Django REST Framework', 'APIs'],
                'project_type' => 'BACKEND DEVELOPMENT',
                'symbol' => 'API',
                'theme' => 'bg-ink/5',
                'image_path' => 'images/projects/triagesync.jpg',
                'github_url' => 'https://github.com/GDG-Hackaton-G8-Triage-Sync',
            ],
            [
                'name' => 'ProLink',
                'category' => 'Mobile Apps',
                'description' => 'A Flutter-based interface project developed in a hackathon environment.',
                'technologies' => ['Flutter', 'Dart', 'UI Development'],
                'project_type' => 'HACKATHON PROJECT',
                'symbol' => 'PL',
                'theme' => 'bg-coral/10',
                'image_path' => 'images/projects/prolink.jpg',
                'github_url' => null,
            ],
            [
                'name' => 'Supervised Machine Learning',
                'category' => 'AI & Machine Learning',
                'description' => 'Hands-on regression and classification projects exploring supervised machine learning techniques.',
                'technologies' => ['Python', 'Machine Learning', 'Scikit-learn'],
                'project_type' => 'MACHINE LEARNING',
                'symbol' => 'ML',
                'theme' => 'bg-ink/5',
                'image_path' => 'images/projects/supervised-ml.jpg',
                'github_url' => 'https://github.com/samrawitsissay/machine-learning-prodigy',
            ],
            [
                'name' => 'GDSC Flutter Capstone',
                'category' => 'Experiments',
                'description' => 'A collaborative Flutter capstone project completed as part of the Google Developer Student Clubs learning track.',
                'technologies' => ['Flutter', 'Dart', 'Teamwork'],
                'project_type' => 'COLLABORATIVE PROJECT',
                'symbol' => 'G',
                'theme' => 'bg-coral/10',
                'image_path' => 'images/projects/gdsc-flutter.jpg',
                'github_url' => 'https://github.com/sammysamuti/GDSC_FLUTTER_CAPSTONE_PROJECT_TEAM_2',
            ],
        ];

        foreach ($projects as $index => $project) {
            Project::firstOrCreate(
                ['slug' => Str::slug($project['name'])],
                array_merge($project, [
                    'sort_order' => $index + 1,
                    'is_visible' => true,
                ])
            );
        }
    }
}
