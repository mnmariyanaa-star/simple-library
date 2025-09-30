<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Laravel for Beginners',
                'author' => 'John Doe',
                'year' => 2020,
                'cover' => 'images/laravel.jpg',
            ],
            [
                'title' => 'Mastering PHP',
                'author' => 'Jane Smith',
                'year' => 2019,
                'cover' => 'images/php.jpg',
            ],
            [
                'title' => 'MySQL Basics',
                'author' => 'Albert Tan',
                'year' => 2021,
                'cover' => 'images/mysql.jpg',
            ],
            [
                'title' => 'API Development',
                'author' => 'Maria Green',
                'year' => 2022,
                'cover' => 'images/api.jpg',
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert Martin',
                'year' => 2008,
                'cover' => 'images/cleancode.jpg',
            ],
        ]);
    }
}
