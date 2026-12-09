<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $movies = [
            [
                'title' => 'Аватар',
                'description' => 'На далёкой планете Пандора бывший морской пехотинец оказывается втянут в конфликт между людьми и местными жителями.',
                'genre' => 'Фантастика',
                'release_year' => 2009,
                'rating' => 7.9,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Аватар: Путь воды',
                'description' => 'Джейк Салли и Нейтири защищают свою семью и народ от новой угрозы.',
                'genre' => 'Фантастика',
                'release_year' => 2022,
                'rating' => 7.6,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Побег из Шоушенка',
                'description' => 'История банкира, который сохраняет надежду и стремится к свободе в тюрьме Шоушенк.',
                'genre' => 'Драма',
                'release_year' => 1994,
                'rating' => 9.3,
                'poster' => 'https://thumbs.dfs.ivi.ru/storage0/contents/4/7/d6b8ad38944163a59fbe9f95414305.jpg',
            ],
            [
                'title' => 'Крёстный отец',
                'description' => 'Эпическая история семьи Корлеоне и её влияния в мире организованной преступности.',
                'genre' => 'Криминал',
                'release_year' => 1972,
                'rating' => 9.2,
                'poster' => 'https://cdnrrviubnyuntopbez5.svc.cdn.yandex.net/get-kinopoisk-image/10703959/ebf237d7-64a3-4b75-98f1-d228d54658e5/600x900null',
            ],
            [
                'title' => 'Форрест Гамп',
                'description' => 'Жизнь простого и доброго человека, который становится свидетелем важных событий истории.',
                'genre' => 'Драма',
                'release_year' => 1994,
                'rating' => 8.8,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Властелин колец: Братство кольца',
                'description' => 'Хоббит Фродо отправляется в опасное путешествие, чтобы уничтожить могущественное кольцо.',
                'genre' => 'Фэнтези',
                'release_year' => 2001,
                'rating' => 8.9,
                'poster' => 'https://upload.wikimedia.org/wikipedia/ru/0/08/The_Lord_of_the_Rings._The_Fellowship_of_the_Ring_%E2%80%94_movie.jpg?utm_source=ru.wikipedia.org&utm_campaign=index&utm_content=original',
            ],
            [
                'title' => 'Властелин колец: Две крепости',
                'description' => 'Братство разделяется, а борьба за Средиземье становится всё опаснее.',
                'genre' => 'Фэнтези',
                'release_year' => 2002,
                'rating' => 8.8,
                'poster' => 'https://cdnrrviubnyuntopbez5.svc.cdn.yandex.net/get-kinopoisk-image/6201401/772093e4-7f68-49aa-a805-d654693aee26/220x330',
            ],
            [
                'title' => 'Властелин колец: Возвращение короля',
                'description' => 'Финальная битва за Средиземье и завершение великого путешествия Фродо.',
                'genre' => 'Фэнтези',
                'release_year' => 2003,
                'rating' => 9.0,
                'poster' => 'https://cdnrrviubnyuntopbez5.svc.cdn.yandex.net/get-kinopoisk-image/4303601/e410c71f-baa1-4fe5-bb29-aedb4662f49b/220x330',
            ],
            [
                'title' => 'Зелёная миля',
                'description' => 'Надзиратель тюрьмы сталкивается с необычным заключённым, обладающим удивительной силой.',
                'genre' => 'Драма',
                'release_year' => 1999,
                'rating' => 9.0,
                'poster' => 'https://upload.wikimedia.org/wikipedia/ru/b/b0/Green_mile_film.jpg?utm_source=ru.wikipedia.org&utm_campaign=index&utm_content=original',
            ],
            [
                'title' => 'Гладиатор',
                'description' => 'Римский генерал становится гладиатором и стремится отомстить за свою семью.',
                'genre' => 'Исторический',
                'release_year' => 2000,
                'rating' => 8.5,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Титаник',
                'description' => 'История любви Джека и Розы на борту легендарного океанского лайнера.',
                'genre' => 'Мелодрама',
                'release_year' => 1997,
                'rating' => 7.9,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Джокер',
                'description' => 'История становления Артура Флека и его превращения в опасного преступника.',
                'genre' => 'Драма',
                'release_year' => 2019,
                'rating' => 8.4,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Железный человек',
                'description' => 'Гениальный инженер Тони Старк создаёт высокотехнологичный костюм и становится супергероем.',
                'genre' => 'Фантастика',
                'release_year' => 2008,
                'rating' => 7.9,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Мстители: Финал',
                'description' => 'Оставшиеся герои объединяются, чтобы изменить судьбу Вселенной.',
                'genre' => 'Боевик',
                'release_year' => 2019,
                'rating' => 8.4,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Человек-паук: Нет пути домой',
                'description' => 'Питер Паркер обращается к магии, чтобы вернуть свою тайную личность.',
                'genre' => 'Боевик',
                'release_year' => 2021,
                'rating' => 8.2,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Одержимость',
                'description' => 'Молодой барабанщик стремится к совершенству под руководством жестокого преподавателя.',
                'genre' => 'Драма',
                'release_year' => 2014,
                'rating' => 8.5,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Остров проклятых',
                'description' => 'Федеральный маршал расследует исчезновение пациентки психиатрической больницы.',
                'genre' => 'Триллер',
                'release_year' => 2010,
                'rating' => 8.2,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Престиж',
                'description' => 'Два иллюзиониста вступают в опасное соперничество ради величайшего фокуса.',
                'genre' => 'Триллер',
                'release_year' => 2006,
                'rating' => 8.5,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Семь',
                'description' => 'Два детектива расследуют серию преступлений, связанных с семью смертными грехами.',
                'genre' => 'Триллер',
                'release_year' => 1995,
                'rating' => 8.6,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Бойцовский клуб',
                'description' => 'Обычный офисный работник знакомится с загадочным человеком и создаёт подпольный клуб.',
                'genre' => 'Драма',
                'release_year' => 1999,
                'rating' => 8.8,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Паразиты',
                'description' => 'Бедная семья постепенно внедряется в жизнь богатого семейства.',
                'genre' => 'Триллер',
                'release_year' => 2019,
                'rating' => 8.5,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Безумный Макс: Дорога ярости',
                'description' => 'В постапокалиптическом мире герои пытаются вырваться из власти жестокого диктатора.',
                'genre' => 'Боевик',
                'release_year' => 2015,
                'rating' => 8.1,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Дэдпул',
                'description' => 'Необычный антигерой отправляется на поиски человека, разрушившего его жизнь.',
                'genre' => 'Комедия',
                'release_year' => 2016,
                'rating' => 8.0,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Веном',
                'description' => 'Журналист Эдди Брок становится носителем инопланетного симбиота.',
                'genre' => 'Фантастика',
                'release_year' => 2018,
                'rating' => 6.7,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
            [
                'title' => 'Один дома',
                'description' => 'Мальчик случайно остаётся один дома и защищает жилище от двух грабителей.',
                'genre' => 'Комедия',
                'release_year' => 1990,
                'rating' => 7.7,
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQflIanLjIMNZNSLVOtEeeYA7TqP0bAm9Y-zVa82iua4A&s=10',
            ],
        ];

        foreach ($movies as $movie) {
    Movie::updateOrCreate(
        ['title' => $movie['title']],
        $movie
    );
}
    }
}
