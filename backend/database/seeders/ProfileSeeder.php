<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'John Vincent T. Macayanan',
                'title' => 'Mobile & Full-Stack Application Developer',
                'bio' =>
                    "Mobile and full-stack application developer with experience building and maintaining 11 production mobile applications at Myracle Innovation Inc. I develop Android and iOS apps with Flutter and Dart, build REST APIs using PHP and MySQL, and integrate Xendit payments and Firebase Cloud Messaging. My work spans customer rewards, franchise operations, delivery, vending hardware, construction reporting, and hybrid mobile and web applications.\n\n"
                    . "Cum Laude graduate with a Bachelor of Science in Information Technology from Central Luzon State University.",
                'location' => 'Kamuning, Quezon City, Philippines',
                'email' => 'mac.jvincent@gmail.com',
                'phone' => '+63 949 791 8144',
                'github_url' => 'https://github.com/VINCENT-DIGITALS',
            ]
        );
    }
}
