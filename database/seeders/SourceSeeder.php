<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sources = [
            ['name' => 'NewsAPI', 'base_url' => 'https://newsapi.org'],
            ['name' => 'OpenNews', 'base_url' => 'https://opennews.org'],
            ['name' => 'NewsCred', 'base_url' => 'https://www.newscred.com'],
            ['name' => 'The Guardian', 'base_url' => 'https://content.guardianapis.com'],
            ['name' => 'New York Times', 'base_url' => 'https://www.nytimes.com'],
            ['name' => 'BBC News', 'base_url' => 'https://www.bbc.com'],
            ['name' => 'NewsAPI.org', 'base_url' => 'https://newsapi.org'],
        ];

        foreach ($sources as $source) {
            \App\Models\Source::updateOrCreate(
                ['name' => $source['name']],
                ['base_url' => $source['base_url']]
            );
        }
    }
}
