<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch categories by title
        $sportsCards = Category::where('title', 'Sports Cards')->firstOrFail();
        $tcg = Category::where('title', 'TCG')->firstOrFail();
        $autographMemorabilia = Category::where('title', 'Autograph Memorabilia')->firstOrFail();

        // Sports Cards SubCategories
        $sportsSubCategories = [
            'Soccer', 'Football', 'Boxing', 'Baseball', 'MMA', 'NHL',
            'Basketball', 'WNBA', 'NBA', 'Golf', 'Tennis', 'Wrestling', 'Other'
        ];

        foreach ($sportsSubCategories as $subCategory) {
            SubCategory::create([
                'category_id' => $sportsCards->id,
                'title' => $subCategory,
                'slug' => Str::slug($subCategory . '-sports-cards'),
                'trending' => false,
                'popular' => false,
            ]);
        }

        // TCG SubCategories
        $tcgSubCategories = [
            'Pokemon', 'Magic The Gathering', 'Other'
        ];

        foreach ($tcgSubCategories as $subCategory) {
            SubCategory::create([
                'category_id' => $tcg->id,
                'title' => $subCategory,
                'slug' => Str::slug($subCategory . '-tcg'),
                'trending' => false,
                'popular' => false,
            ]);
        }

        // Autograph Memorabilia SubCategories
        $autographSubCategories = [
            'Sports', 'Movies', 'Music', 'Pop Culture', 'Other'
        ];

        foreach ($autographSubCategories as $subCategory) {
            SubCategory::create([
                'category_id' => $autographMemorabilia->id,
                'title' => $subCategory,
                'slug' => Str::slug($subCategory . '-autograph-memorabilia'),
                'trending' => false,
                'popular' => false,
            ]);
        }
    }
}