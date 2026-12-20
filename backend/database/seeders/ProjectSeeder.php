<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Cascade-deletes project_images; sets comments.project_id to null.
        DB::table('projects')->delete();

        $projects = [
            // ─── Myracle Innovation — B1T1 Takeaway Coffee suite ───
            [
                'title' => 'B1T1 Franchisee',
                'short_description' => 'Franchise operations app for operational monitoring and product ordering.',
                'full_description' => 'Developed and maintained the B1T1 Franchisee mobile application, supporting franchise operations with monitoring, product ordering, and REST API integration using Flutter, PHP, and Google Cloud Platform.',
                'category' => 'Mobile App',
                'status' => 'ongoing',
                'role' => 'App Developer',
                'start_date' => '2025-09-21',
                'tech_stack' => ['Flutter', 'Dart', 'PHP', 'GCP', 'RESTful API'],
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'B1T1 Barista',
                'short_description' => 'Store operations app for reporting, monitoring, and inventory ordering.',
                'full_description' => 'Built and maintained the B1T1 Barista mobile application with store reporting, operational monitoring, inventory ordering, and backend integration as part of the B1T1 application ecosystem.',
                'category' => 'Mobile App',
                'status' => 'ongoing',
                'role' => 'App Developer',
                'start_date' => '2025-10-07',
                'tech_stack' => ['Flutter', 'Dart', 'PHP', 'GCP'],
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'B1T1 Rewards',
                'short_description' => 'Customer app for product ordering, membership, and rewards.',
                'full_description' => 'Contributed to the development and maintenance of B1T1 Rewards, a customer application for product ordering, membership tracking, and rewards.',
                'category' => 'Mobile App',
                'status' => 'ongoing',
                'role' => 'App Developer',
                'start_date' => '2025-11-10',
                'tech_stack' => ['Flutter', 'Dart', 'PHP', 'GCP'],
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'B1T1 Rider',
                'short_description' => 'Delivery service app with order coordination and backend API integration.',
                'full_description' => 'Developed delivery service functionalities connected to the customer application, including order coordination and backend API integration.',
                'category' => 'Mobile App',
                'status' => 'ongoing',
                'role' => 'App Developer',
                'start_date' => '2025-11-10',
                'tech_stack' => ['Flutter', 'Dart', 'PHP', 'GCP'],
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'B1T1 World',
                'short_description' => 'Employee communication and coordination app with task tracking and franchise collaboration.',
                'full_description' => 'Built B1T1 World, an internal employee communication and coordination application with task tracking and franchise collaboration features.',
                'category' => 'Mobile App',
                'status' => 'ongoing',
                'role' => 'App Developer',
                'start_date' => '2026-03-12',
                'tech_stack' => ['Flutter', 'Dart', 'PHP', 'GCP'],
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'B1T1 RTD',
                'short_description' => 'Platform for ready-to-drink product ordering and backend service integration.',
                'full_description' => 'Developed a platform for ready-to-drink product ordering and backend service integration.',
                'category' => 'Mobile App',
                'status' => 'not-launched',
                'role' => 'App Developer',
                'start_date' => '2026-03-18',
                'tech_stack' => ['Flutter', 'Dart', 'PHP', 'GCP'],
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'B1T1 Vending',
                'short_description' => 'Mobile application integrating with vending machine hardware.',
                'full_description' => 'Contributed to B1T1 Vending, a mobile application involving vending machine hardware integration, using Flutter and backend services.',
                'category' => 'Mobile App',
                'status' => 'ongoing',
                'role' => 'App Developer',
                'tech_stack' => ['Flutter', 'Dart', 'PHP', 'GCP'],
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'JM Pocket',
                'short_description' => 'Executive communication and coordination application for managing employee and franchise operations.',
                'full_description' => 'Created an executive communication and coordination application for managing employee and franchise operations.',
                'category' => 'Mobile App',
                'status' => 'ongoing',
                'role' => 'App Developer',
                'start_date' => '2026-04-21',
                'tech_stack' => ['Flutter', 'Dart', 'PHP', 'GCP'],
                'is_featured' => false,
                'is_published' => true,
            ],

            // ─── Client: Wonder Society ───
            [
                'title' => 'Wonder Society',
                'short_description' => 'Family membership platform for events, rewards, and progress tracking.',
                'full_description' => 'Developing Wonder Society, a family membership platform with ordering, event and schedule booking, rewards, CCTV monitoring, and family progress tracking. Also building its backend APIs with PHP and Laravel.',
                'category' => 'Web & Mobile',
                'status' => 'in-progress',
                'role' => 'Full-stack',
                'start_date' => null,
                'tech_stack' => ['Flutter', 'PHP', 'Laravel', 'RESTful API'],
                'is_featured' => true,
                'is_published' => true,
            ],

            // ─── Myracle Innovation Inc. — Internal ───
            [
                'title' => 'MyHim',
                'short_description' => 'Task and mission management app that turns tasks into high-impact missions.',
                'full_description' => 'Developed a hybrid mobile and web application for task and mission management, connecting a Flutter mobile app with a PHP web interface through WebView.',
                'category' => 'Web & Mobile',
                'status' => 'ongoing',
                'role' => 'App Developer',
                'tech_stack' => ['Flutter', 'PHP', 'Bootstrap', 'CSS', 'WebView'],
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Logbook',
                'short_description' => 'Construction progress and work reporting application.',
                'full_description' => 'Built a digital construction progress and work logging application to support project reporting and monitoring workflows.',
                'category' => 'Mobile App',
                'status' => 'ongoing',
                'role' => 'App Developer',
                'start_date' => '2026-05-19',
                'tech_stack' => ['Flutter', 'Dart', 'PHP', 'GCP'],
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Connect Plus',
                'short_description' => 'Partnership management application for communication and collaboration workflows.',
                'full_description' => 'Designed and initiated development for a partnership management application focused on communication and collaboration workflows. UI design completed Dec 3, 2025; development started but postponed.',
                'category' => 'Mobile App',
                'status' => 'paused',
                'role' => 'App Developer & UI Designer',
                'start_date' => '2025-12-03',
                'tech_stack' => ['Flutter', 'Figma'],
                'is_featured' => false,
                'is_published' => true,
            ],

            // ─── Academic Projects ───
            [
                'title' => 'FireFly — Movie Booking System',
                'short_description' => 'Full-stack movie booking platform with scheduling and ticket management.',
                'full_description' => 'Developed a full-stack movie booking platform using HTML, CSS, JavaScript, PHP, and MySQL with scheduling and ticket management functionalities.',
                'category' => 'Academic',
                'status' => 'completed',
                'role' => 'Full-stack',
                'tech_stack' => ['PHP', 'MySQL', 'HTML', 'CSS', 'JavaScript'],
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'GRILLEDEC — Restaurant Website',
                'short_description' => 'Responsive restaurant website showcasing menus, services, and business information.',
                'full_description' => 'Created a responsive restaurant website showcasing menus, services, and business information using HTML, CSS, and JavaScript.',
                'category' => 'Academic',
                'status' => 'completed',
                'role' => 'Frontend Developer',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript'],
                'is_featured' => false,
                'is_published' => true,
            ],

            // ─── This portfolio site ───
            [
                'title' => 'Portfolio Platform',
                'short_description' => 'Full-stack portfolio site with public pages and an admin CMS.',
                'full_description' => 'A dynamic portfolio platform with public pages, blogs, comment moderation, contact form, media library, and an admin CMS. Frontend: Next.js + TypeScript + TailwindCSS. Backend: Laravel + Sanctum (SPA cookie auth). Database: Supabase Postgres. Storage: Supabase Storage.',
                'category' => 'Web App',
                'status' => 'completed',
                'role' => 'Full-stack',
                'tech_stack' => ['Next.js', 'TypeScript', 'TailwindCSS', 'Laravel', 'PostgreSQL', 'Supabase'],
                'is_featured' => false,
                'is_published' => true,
                'github_url' => 'https://github.com/VINCENT-DIGITALS/portfolio-admin',
            ],
        ];

        foreach ($projects as $i => $p) {
            Project::create($p + ['sort_order' => $i]);
        }
    }
}
