<?php

use Illuminate\Support\Facades\Route;

$films = [
    1 => ['id' => 1, 'title' => 'Начало', 'year' => '2010', 'genre' => 'Фантастика', 'rating' => '8.8', 'poster' => 'https://image.tmdb.org/t/p/w500/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg'],
    2 => ['id' => 2, 'title' => 'Оппенгеймер', 'year' => '2023', 'genre' => 'Драма', 'rating' => '8.3', 'poster' => 'https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg'],
    3 => ['id' => 3, 'title' => 'Тёмный рыцарь', 'year' => '2008', 'genre' => 'Боевик', 'rating' => '9.0', 'poster' => 'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg'],
    4 => ['id' => 4, 'title' => 'Интерстеллар', 'year' => '2014', 'genre' => 'Фантастика', 'rating' => '8.7', 'poster' => 'https://image.tmdb.org/t/p/w500/5KCVkau1HEl7ZzfPsKAPM0sMiKc.jpg'],
    5 => ['id' => 5, 'title' => 'Матрица', 'year' => '1999', 'genre' => 'Фантастика', 'rating' => '8.7', 'poster' => 'https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg'],
    6 => ['id' => 6, 'title' => 'Гладиатор', 'year' => '2000', 'genre' => 'Боевик', 'rating' => '8.5', 'poster' => 'https://image.tmdb.org/t/p/w500/ty8TGRuvJLPUmAR1H1nRIsgwvim.jpg'],
    7 => ['id' => 7, 'title' => 'Побег из Шоушенка', 'year' => '1994', 'genre' => 'Драма', 'rating' => '9.3', 'poster' => 'https://image.tmdb.org/t/p/w500/q6y0Go1tsGEsmtFryDOJo3dEmqu.jpg'],
    8 => ['id' => 8, 'title' => 'Зелёная миля', 'year' => '1999', 'genre' => 'Драма', 'rating' => '9.0', 'poster' => 'https://image.tmdb.org/t/p/w500/8VG8fDNiy50H4FedGwdSVUPoaJe.jpg'],
    9 => ['id' => 9, 'title' => 'Джокер', 'year' => '2019', 'genre' => 'Драма', 'rating' => '8.4', 'poster' => 'https://image.tmdb.org/t/p/w500/udDclJoHjfjb8Ekgsd4FDteOkCU.jpg'],
    10 => ['id' => 10, 'title' => 'Мстители: Финал', 'year' => '2019', 'genre' => 'Боевик', 'rating' => '8.4', 'poster' => 'https://image.tmdb.org/t/p/w500/or06FN3Dka5tukK1e9sl16pB3iy.jpg'],
    11 => ['id' => 11, 'title' => 'Человек-паук: Нет пути домой', 'year' => '2021', 'genre' => 'Боевик', 'rating' => '8.2', 'poster' => 'https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg'],
    12 => ['id' => 12, 'title' => 'Интерстеллар', 'year' => '2014', 'genre' => 'Фантастика', 'rating' => '8.7', 'poster' => 'https://image.tmdb.org/t/p/w500/5KCVkau1HEl7ZzfPsKAPM0sMiKc.jpg'],
    13 => ['id' => 13, 'title' => 'Паразиты', 'year' => '2019', 'genre' => 'Драма', 'rating' => '8.5', 'poster' => 'https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg'],
    14 => ['id' => 14, 'title' => 'Дюна', 'year' => '2021', 'genre' => 'Фантастика', 'rating' => '8.0', 'poster' => 'https://image.tmdb.org/t/p/w500/d5NXSklXo0qyIYkgV94XAgMIckC.jpg'],
    15 => ['id' => 15, 'title' => 'Титаник', 'year' => '1997', 'genre' => 'Драма', 'rating' => '7.9', 'poster' => 'https://image.tmdb.org/t/p/w500/9xjZS2rlVxm8SFx8kPC3aIGCOYQ.jpg'],
    16 => ['id' => 16, 'title' => 'Аватар', 'year' => '2009', 'genre' => 'Фантастика', 'rating' => '7.9', 'poster' => 'https://image.tmdb.org/t/p/w500/7G9915LfUQ2lVfwMEEhDsn3kT4B.jpg'],
    17 => ['id' => 17, 'title' => 'Человек-паук', 'year' => '2021', 'genre' => 'Боевик', 'rating' => '8.2', 'poster' => 'https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg'],
    18 => ['id' => 18, 'title' => 'Оппенгеймер', 'year' => '2023', 'genre' => 'Драма', 'rating' => '8.3', 'poster' => 'https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg'],
    19 => ['id' => 19, 'title' => 'Властелин колец', 'year' => '2001', 'genre' => 'Фантастика', 'rating' => '8.9', 'poster' => 'https://image.tmdb.org/t/p/w500/5OPg6M0yHr21Ovs1fni2H1xpKuF.jpg'],
    20 => ['id' => 20, 'title' => 'Очень плохие мамочки', 'year' => '2016', 'genre' => 'Комедия', 'rating' => '6.2', 'poster' => 'https://image.tmdb.org/t/p/w500/8Y43POKjjKDGI9MH89NW0NAzzp8.jpg'],
    21 => ['id' => 21, 'title' => 'Оно', 'year' => '2017', 'genre' => 'Ужасы', 'rating' => '7.3', 'poster' => 'https://image.tmdb.org/t/p/w500/1wY4psJ5NVEhCuOYROwLH2XExM2.jpg'],
    22 => ['id' => 22, 'title' => 'Чудо-женщина', 'year' => '2017', 'genre' => 'Боевик', 'rating' => '7.4', 'poster' => 'https://image.tmdb.org/t/p/w500/8UlWHLMpgZm9bx6QYh0NFoq67TZ.jpg'],
    23 => ['id' => 23, 'title' => 'Джентльмены', 'year' => '2019', 'genre' => 'Комедия', 'rating' => '7.8', 'poster' => 'https://image.tmdb.org/t/p/w500/4q2hz2m8hubgvijz8Ez0T2Os2Yv.jpg'],
    24 => ['id' => 24, 'title' => 'Звёздные войны', 'year' => '1977', 'genre' => 'Фантастика', 'rating' => '8.6', 'poster' => 'https://image.tmdb.org/t/p/w500/6FfCtAuVAW8XJjZ7eWeLibRLWTw.jpg'],
    25 => ['id' => 25, 'title' => 'Заклятие', 'year' => '2013', 'genre' => 'Ужасы', 'rating' => '7.5', 'poster' => 'https://image.tmdb.org/t/p/w500/9E2y5Q7WlCVNEhP5GiVTjhEhx1o.jpg'],
    26 => ['id' => 26, 'title' => 'Астрал', 'year' => '2010', 'genre' => 'Ужасы', 'rating' => '6.8', 'poster' => 'https://image.tmdb.org/t/p/w500/3h1JZGDhZ8nzxdgvkxha0qBqi05.jpg'],
    27 => ['id' => 27, 'title' => 'Тихое место', 'year' => '2018', 'genre' => 'Ужасы', 'rating' => '7.5', 'poster' => 'https://image.tmdb.org/t/p/w500/t6HIqrRAclMCA60NsSmeqe9RmNV.jpg'],
    28 => ['id' => 28, 'title' => 'Сияние', 'year' => '1980', 'genre' => 'Ужасы', 'rating' => '8.4', 'poster' => 'https://image.tmdb.org/t/p/w500/2uNW4WbgBXL25BAbXGLnLqX71Sw.jpg'],
    29 => ['id' => 29, 'title' => 'Крик', 'year' => '1996', 'genre' => 'Ужасы', 'rating' => '7.4', 'poster' => 'https://image.tmdb.org/t/p/w500/4D8M6q7u6Z7VZ5u0lQ7uQ0Q0Q0.jpg'],
    30 => ['id' => 30, 'title' => 'Мальчишник в Вегасе', 'year' => '2009', 'genre' => 'Комедия', 'rating' => '7.7', 'poster' => 'https://image.tmdb.org/t/p/w500/6oom5QYQ2yQTMJIbnvbkBL9cHo6.jpg'],
    31 => ['id' => 31, 'title' => 'Маска', 'year' => '1994', 'genre' => 'Комедия', 'rating' => '6.9', 'poster' => 'https://image.tmdb.org/t/p/w500/7W0G3YECgDAfnuiHG91r8WqgIOe.jpg'],
    32 => ['id' => 32, 'title' => 'Один дома', 'year' => '1990', 'genre' => 'Комедия', 'rating' => '7.7', 'poster' => 'https://image.tmdb.org/t/p/w500/8W8i6i4f8Q6q2s5k9v3x1.jpg'],
    33 => ['id' => 33, 'title' => 'Мы — Миллеры', 'year' => '2013', 'genre' => 'Комедия', 'rating' => '7.0', 'poster' => 'https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg'],
    34 => ['id' => 34, 'title' => '1+1', 'year' => '2011', 'genre' => 'Комедия', 'rating' => '8.5', 'poster' => 'https://image.tmdb.org/t/p/w500/2CAL2433ZeIihfX1Hb2139CX0pW.jpg'],
];

Route::get('/', function () {
    return view('home');
});

Route::get('/film/{id}', function (int $id) use ($films) {
    abort_unless(isset($films[$id]), 404);
    return view('film', ['film' => $films[$id]]);
})->name('film.show');
