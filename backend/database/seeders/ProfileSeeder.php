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
                'title' => 'Senior App Developer',
                'bio' =>
                    "Mobile and full-stack application developer based in Quezon City, building and maintaining production applications with Flutter, PHP, Laravel, and Google Cloud Platform. At Myracle Innovation Inc., I contribute across a connected product suite that includes B1T1 Rewards, Franchisee, Barista, Rider, World, RTD, and Vending, alongside applications for Wonder Society, JM Pocket, MyHim, and LogBook. My work spans cross-platform mobile development, backend APIs, third-party integrations, and application maintenance.\n\n"
                    . "Senior App Developer and Cum Laude Information Technology graduate of Central Luzon State University. I focus on clean architecture, practical product experiences, and reliable software that supports real operations.",
                'location' => 'Kamuning, Quezon City, Philippines',
                'email' => 'mac.jvincent@gmail.com',
                'phone' => '+63 949 791 8144',
                'github_url' => 'https://github.com/VINCENT-DIGITALS',
            ]
        );
    }
}
