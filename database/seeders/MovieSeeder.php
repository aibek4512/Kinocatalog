<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        Movie::insert([
            [
                'title' => 'Интерстеллар',
                'description' => 'Путешествие через космос ради спасения человечества.',
                'genre' => 'Фантастика',
                'release_year' => 2014,
                'rating' => 8.7,
                'poster' => 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg',
            ],
            [
                'title' => 'Начало',
                'description' => 'Вор проникает в сны людей.',
                'genre' => 'Триллер',
                'release_year' => 2010,
                'rating' => 8.8,
                'poster' => 'https://image.tmdb.org/t/p/w500/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg',
            ],
            [
                'title' => 'Матрица',
                'description' => 'Человек узнаёт правду о виртуальном мире.',
                'genre' => 'Боевик',
                'release_year' => 1999,
                'rating' => 8.7,
                'poster' => 'https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg',
            ],
            [
                'title' => 'Дюна',
                'description' => 'История Пола Атрейдеса на планете Арракис.',
                'genre' => 'Фантастика',
                'release_year' => 2021,
                'rating' => 8.0,
                'poster' => 'https://image.tmdb.org/t/p/w500/d5NXSklXo0qyIYkgV94XAgMIckC.jpg',
            ],
            [
                'title' => 'Тёмный рыцарь',
                'description' => 'Бэтмен против Джокера.',
                'genre' => 'Боевик',
                'release_year' => 2008,
                'rating' => 9.0,
                'poster' => 'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg',
            ],
        ]);
    }
}