<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Seed the application's books.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Les Misérables',
                'isbn' => '9782070409228',
                'description' => 'Le destin croisé de personnages dans la France du XIXe siècle.',
                'category' => 'Roman',
                'author' => 'Victor Hugo',
            ],
            [
                'title' => 'Notre-Dame de Paris',
                'isbn' => '9782253004226',
                'description' => 'Une fresque autour de la cathédrale parisienne.',
                'category' => 'Roman',
                'author' => 'Victor Hugo',
            ],
            [
                'title' => '1984',
                'isbn' => '9782070368228',
                'description' => 'Une société totalitaire sous la surveillance permanente.',
                'category' => 'Science-fiction',
                'author' => 'George Orwell',
            ],
            [
                'title' => 'La Ferme des animaux',
                'isbn' => '9782070369171',
                'description' => 'Une fable satirique sur le pouvoir et la révolution.',
                'category' => 'Science-fiction',
                'author' => 'George Orwell',
            ],
            [
                'title' => 'Le Petit Prince',
                'isbn' => '9782070612758',
                'description' => 'Un conte poétique et philosophique.',
                'category' => 'Philosophie',
                'author' => 'Antoine de Saint-Exupéry',
            ],
            [
                'title' => 'Le Crime de l\'Orient-Express',
                'isbn' => '9782702437995',
                'description' => 'Hercule Poirot enquête à bord d\'un train bloqué par la neige.',
                'category' => 'Policier',
                'author' => 'Agatha Christie',
            ],
            [
                'title' => 'L\'Étranger',
                'isbn' => '9782070360024',
                'description' => 'Le récit de Meursault, entre absurde et indifférence.',
                'category' => 'Roman',
                'author' => 'Albert Camus',
            ],
            [
                'title' => 'Sapiens',
                'isbn' => '9782226257017',
                'description' => 'Une brève histoire de l\'humanité.',
                'category' => 'Histoire',
                'author' => 'Yuval Noah Harari',
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['isbn' => $book['isbn']],
                [
                    'title' => $book['title'],
                    'description' => $book['description'],
                    'category_id' => Category::where('name', $book['category'])->value('id'),
                    'author_id' => Author::where('name', $book['author'])->value('id'),
                    'available' => true,
                ],
            );
        }
    }
}
