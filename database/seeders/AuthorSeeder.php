<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Seed the application's authors.
     */
    public function run(): void
    {
        $authors = [
            ['name' => 'Victor Hugo', 'biography' => 'Écrivain et poète français du XIXe siècle.'],
            ['name' => 'George Orwell', 'biography' => 'Écrivain britannique, auteur de 1984.'],
            ['name' => 'Antoine de Saint-Exupéry', 'biography' => 'Aviateur et écrivain français.'],
            ['name' => 'Agatha Christie', 'biography' => 'Reine britannique du roman policier.'],
            ['name' => 'Albert Camus', 'biography' => 'Écrivain et philosophe français.'],
            ['name' => 'Yuval Noah Harari', 'biography' => 'Historien et essayiste israélien.'],
        ];

        foreach ($authors as $author) {
            Author::updateOrCreate(
                ['name' => $author['name']],
                ['biography' => $author['biography']],
            );
        }
    }
}
