<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Link;

class LinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Link::create([
            'title' => 'My LinkedIn Profile',
            'url' => 'https://linkedin.com/in/williampgdias',
        ]);

        Link::create([
            'title' => 'My GitHub Portfolio',
            'url' => 'https://github.com/williampgdias',
        ]);

        Link::create([
            'title' => 'Job Tracker Project (PHP)',
            'url' => 'https://github.com/williampgdias/job-tracker',
        ]);

        Link::create([
            'title' => 'Contact Me via Email',
            'url' => 'mailto:smdwilliam89@gmail.com',
        ]);
    }
}