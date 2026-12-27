
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Adventure',
            'Classics',
            'Drama',
            'Dystopian',
            'Fantasy',
            'Fiction',
            'Filipiniana',
            'Historical Fiction',
            'Literary Fiction',
            'Poetry',
            'Political Fiction',
            'Reference',
            'Romance',
            'Science Fiction',
            'Young Adult',
        ] as $name) {
            Category::firstOrCreate([
                'name' => $name,
            ]);
        }
    }
}
