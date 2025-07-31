<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;
use Illuminate\Support\Str;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $states = [
            ['title' => 'Alabama', 'percentage' => 4.0],
            ['title' => 'Alaska', 'percentage' => 0.0],
            ['title' => 'Arizona', 'percentage' => 5.6],
            ['title' => 'Arkansas', 'percentage' => 6.5],
            ['title' => 'California', 'percentage' => 6.0],
            ['title' => 'Colorado', 'percentage' => 2.9],
            ['title' => 'Connecticut', 'percentage' => 6.4],
            ['title' => 'Delaware', 'percentage' => 0.0],
            ['title' => 'District of Columbia', 'percentage' => 6.0],
            ['title' => 'Florida', 'percentage' => 6.0],
            ['title' => 'Georgia', 'percentage' => 4.0],
            ['title' => 'Hawaii', 'percentage' => 4.0],
            ['title' => 'Idaho', 'percentage' => 6.0],
            ['title' => 'Illinois', 'percentage' => 6.3],
            ['title' => 'Indiana', 'percentage' => 7.0],
            ['title' => 'Iowa', 'percentage' => 6.0],
            ['title' => 'Kansas', 'percentage' => 6.5],
            ['title' => 'Kentucky', 'percentage' => 6.0],
            ['title' => 'Louisiana', 'percentage' => 5.0],
            ['title' => 'Maine', 'percentage' => 5.5],
            ['title' => 'Maryland', 'percentage' => 6.0],
            ['title' => 'Massachusetts', 'percentage' => 6.3],
            ['title' => 'Michigan', 'percentage' => 6.0],
            ['title' => 'Minnesota', 'percentage' => 6.9],
            ['title' => 'Mississippi', 'percentage' => 7.0],
            ['title' => 'Missouri', 'percentage' => 4.2],
            ['title' => 'Montana', 'percentage' => 0.0],
            ['title' => 'Nebraska', 'percentage' => 5.5],
            ['title' => 'Nevada', 'percentage' => 4.6],
            ['title' => 'New Hampshire', 'percentage' => 0.0],
            ['title' => 'New Jersey', 'percentage' => 6.6],
            ['title' => 'New Mexico', 'percentage' => 4.9],
            ['title' => 'New York', 'percentage' => 4.0],
            ['title' => 'North Carolina', 'percentage' => 4.8],
            ['title' => 'North Dakota', 'percentage' => 5.0],
            ['title' => 'Ohio', 'percentage' => 5.8],
            ['title' => 'Oklahoma', 'percentage' => 4.5],
            ['title' => 'Oregon', 'percentage' => 0.0],
            ['title' => 'Pennsylvania', 'percentage' => 6.0],
            ['title' => 'Puerto Rico', 'percentage' => 10.5],
            ['title' => 'Rhode Island', 'percentage' => 7.0],
            ['title' => 'South Carolina', 'percentage' => 6.0],
            ['title' => 'South Dakota', 'percentage' => 4.2],
            ['title' => 'Tennessee', 'percentage' => 7.0],
            ['title' => 'Texas', 'percentage' => 6.3],
            ['title' => 'Utah', 'percentage' => 4.9],
            ['title' => 'Vermont', 'percentage' => 6.0],
            ['title' => 'Virginia', 'percentage' => 4.3],
            ['title' => 'Washington', 'percentage' => 6.5],
            ['title' => 'West Virginia', 'percentage' => 6.0],
            ['title' => 'Wisconsin', 'percentage' => 5.0],
            ['title' => 'Wyoming', 'percentage' => 4.0],
        ];

        foreach ($states as $state) {
            State::create([
                'title' => $state['title'],
                'slug' => Str::slug($state['title']),
                'percentage' => $state['percentage'],
                'stripe_tax_rate_id' => null,
            ]);
        }
    }
}