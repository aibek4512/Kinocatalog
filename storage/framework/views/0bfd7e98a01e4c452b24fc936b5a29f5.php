
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>КиноМир — Каталог фильмов</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #101014;
            color: white;
            font-family: Arial, sans-serif;
        }

        header {
            height: 75px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #18181f;
            border-bottom: 1px solid #292933;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #ff4747;
        }

        nav a {
            color: #ddd;
            text-decoration: none;
            margin-left: 25px;
        }

        .hero {
            padding: 75px 8%;
            background: linear-gradient(90deg, #17171e, #351b27);
        }

        .hero h1 {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .hero p {
            color: #bbb;
            font-size: 18px;
            margin-bottom: 25px;
        }

        .search {
            width: 100%;
            max-width: 550px;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #444;
            background: #25252e;
            color: white;
            font-size: 16px;
        }

        main {
            padding: 45px 8%;
        }

        .section-title {
            font-size: 27px;
            margin-bottom: 25px;
        }

        .movies {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 25px;
}

        .movie {
            background: #1d1d25;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
        }

        .movie:hover {
            transform: translateY(-7px);
        }

        .movie img {
    width: 100%;
    aspect-ratio: 2 / 3;
    height: auto;
    object-fit: cover;
    display: block;
}

        .movie-info {
            padding: 15px;
        }

        .movie-info h3 {
            margin-bottom: 8px;
        }

        .movie-info p {
            color: #aaa;
            font-size: 14px;
        }

        .rating {
            color: #ffc107;
            margin-top: 12px;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #888;
            background: #18181f;
            margin-top: 50px;
        }

        @media (max-width: 600px) {
            header {
                padding: 0 5%;
            }

            nav a {
                margin-left: 10px;
                font-size: 13px;
            }

            .hero h1 {
                font-size: 32px;
            }
        }

    
.genres {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 25px;
}

.genre-btn {
    padding: 11px 20px;
    border: 1px solid #444;
    border-radius: 25px;
    background: #25252e;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

.genre-btn:hover,
.genre-btn.active {
    background: #ff4747;
    border-color: #ff4747;
}

.extra-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 20px;
}

.no-results {
    display: none;
    grid-column: 1 / -1;
    padding: 40px 0;
    color: #aaa;
    text-align: center;
}

.movie {
    display: flex;
    flex-direction: column;
}

.movie-info h3 {
    font-size: 16px;
    line-height: 1.3;
}

.extra-filters select {
    padding: 12px 18px;
    border-radius: 8px;
    border: 1px solid #444;
    background: #25252e;
    color: white;
    cursor: pointer;
    font-size: 14px;
}

    </style>
</head>

<body>

<header>
    <div class="logo">КИНОМИР</div>

    <nav>
        <a href="/">Главная</a>
        <a href="#movies">Фильмы</a>
        <a href="#about">О проекте</a>
    </nav>
</header>

<section class="hero">
    <h1>Мир большого кино</h1>
    <p>Находи фильмы, открывай новые истории и выбирай лучшее кино.</p>

    <input
    class="search"
    id="movieSearch"
    type="text"
    placeholder="Поиск фильмов..."
>

<div class="genres">
    <button class="genre-btn active" data-genre="all">Все фильмы</button>
    <button class="genre-btn" data-genre="Боевик">Боевик</button>
    <button class="genre-btn" data-genre="Фантастика">Фантастика</button>
    <button class="genre-btn" data-genre="Драма">Драма</button>
    <button class="genre-btn" data-genre="Комедия">Комедия</button>
    <button class="genre-btn" data-genre="Ужасы">Ужасы</button>

</div>

<div class="extra-filters">

    <select id="yearFilter">
        <option value="all">Все годы</option>
        <option value="2010">2010</option>
        <option value="2008">2008</option>
        <option value="2014">2014</option>
        <option value="2023">2023</option>
    </select>

    <select id="ratingFilter">
        <option value="0">Любой рейтинг</option>
        <option value="7">От 7.0</option>
        <option value="8">От 8.0</option>
        <option value="9">От 9.0</option>
    </select>

    <select id="sortFilter">
        <option value="default">Сортировка: по умолчанию</option>
        <option value="rating-desc">Рейтинг: сначала высокий</option>
        <option value="rating-asc">Рейтинг: сначала низкий</option>
        <option value="year-desc">Год: сначала новые</option>
        <option value="year-asc">Год: сначала старые</option>
        <option value="name-asc">Название: А — Я</option>
        <option value="name-desc">Название: Я — А</option>
    </select>

</div>

</section>

<main id="movies">
    <h2 class="section-title">Популярные фильмы</h2>

    <div class="movies">

<div class="movie">
            <img src="https://image.tmdb.org/t/p/w500/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg" alt="Начало">
            <div class="movie-info">
                <h3>Начало</h3>
                <p>2010 · Фантастика</p>
                <div class="rating">★ 8.8 / 10</div>
            </div>
</div>

<div class="movie">
            <img src="https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg" alt="Оппенгеймер">
            <div class="movie-info">
                <h3>Оппенгеймер</h3>
                <p>2023 · Драма</p>
                <div class="rating">★ 8.3 / 10</div>
            </div>
</div>

<div class="movie">
            <img src="https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg" alt="Тёмный рыцарь">
            <div class="movie-info">
                <h3>Тёмный рыцарь</h3>
                <p>2008 · Боевик</p>
                <div class="rating">★ 9.0 / 10</div>
            </div>
</div>

<div class="movie">
            <img src="https://image.tmdb.org/t/p/w500/5KCVkau1HEl7ZzfPsKAPM0sMiKc.jpg" alt="Интерстеллар">
            <div class="movie-info">
                <h3>Интерстеллар</h3>
                <p>2014 · Фантастика</p>
                <div class="rating">★ 8.7 / 10</div>
            </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg" alt="Матрица">
    <div class="movie-info">
        <h3>Матрица</h3>
        <p>1999 · Фантастика</p>
        <div class="rating">★ 8.7 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/ty8TGRuvJLPUmAR1H1nRIsgwvim.jpg" alt="Гладиатор">
    <div class="movie-info">
        <h3>Гладиатор</h3>
        <p>2000 · Боевик</p>
        <div class="rating">★ 8.5 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/q6y0Go1tsGEsmtFryDOJo3dEmqu.jpg" alt="Побег из Шоушенка">
    <div class="movie-info">
        <h3>Побег из Шоушенка</h3>
        <p>1994 · Драма</p>
        <div class="rating">★ 9.3 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/8VG8fDNiy50H4FedGwdSVUPoaJe.jpg" alt="Зелёная миля">
    <div class="movie-info">
        <h3>Зелёная миля</h3>
        <p>1999 · Драма</p>
        <div class="rating">★ 9.0 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/udDclJoHjfjb8Ekgsd4FDteOkCU.jpg" alt="Джокер">
    <div class="movie-info">
        <h3>Джокер</h3>
        <p>2019 · Драма</p>
        <div class="rating">★ 8.4 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/or06FN3Dka5tukK1e9sl16pB3iy.jpg" alt="Мстители: Финал">
    <div class="movie-info">
        <h3>Мстители: Финал</h3>
        <p>2019 · Боевик</p>
        <div class="rating">★ 8.4 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg" alt="Человек-паук: Нет пути домой">
    <div class="movie-info">
        <h3>Человек-паук: Нет пути домой</h3>
        <p>2021 · Боевик</p>
        <div class="rating">★ 8.2 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg" alt="Паразиты">
    <div class="movie-info">
        <h3>Паразиты</h3>
        <p>2019 · Драма</p>
        <div class="rating">★ 8.5 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/d5NXSklXo0qyIYkgV94XAgMIckC.jpg" alt="Дюна">
    <div class="movie-info">
        <h3>Дюна</h3>
        <p>2021 · Фантастика</p>
        <div class="rating">★ 8.0 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/9xjZS2rlVxm8SFx8kPC3aIGCOYQ.jpg" alt="Титаник">
    <div class="movie-info">
        <h3>Титаник</h3>
        <p>1997 · Драма</p>
        <div class="rating">★ 7.9 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/7G9915LfUQ2lVfwMEEhDsn3kT4B.jpg" alt="Аватар">
    <div class="movie-info">
        <h3>Аватар</h3>
        <p>2009 · Фантастика</p>
        <div class="rating">★ 7.9 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg" alt="Человек-паук">
    <div class="movie-info">
        <h3>Человек-паук</h3>
        <p>2021 · Боевик</p>
        <div class="rating">★ 8.2 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/5OPg6M0yHr21Ovs1fni2H1xpKuF.jpg" alt="Властелин колец">
    <div class="movie-info">
        <h3>Властелин колец</h3>
        <p>2001 · Фантастика</p>
        <div class="rating">★ 8.9 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/8Y43POKjjKDGI9MH89NW0NAzzp8.jpg" alt="Очень плохие мамочки">
    <div class="movie-info">
        <h3>Очень плохие мамочки</h3>
        <p>2016 · Комедия</p>
        <div class="rating">★ 6.2 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/1wY4psJ5NVEhCuOYROwLH2XExM2.jpg" alt="Оно">
    <div class="movie-info">
        <h3>Оно</h3>
        <p>2017 · Ужасы</p>
        <div class="rating">★ 7.3 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/8UlWHLMpgZm9bx6QYh0NFoq67TZ.jpg" alt="Чудо-женщина">
    <div class="movie-info">
        <h3>Чудо-женщина</h3>
        <p>2017 · Боевик</p>
        <div class="rating">★ 7.4 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/4q2hz2m8hubgvijz8Ez0T2Os2Yv.jpg" alt="Джентльмены">
    <div class="movie-info">
        <h3>Джентльмены</h3>
        <p>2019 · Комедия</p>
        <div class="rating">★ 7.8 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/6FfCtAuVAW8XJjZ7eWeLibRLWTw.jpg" alt="Звёздные войны">
    <div class="movie-info">
        <h3>Звёздные войны</h3>
        <p>1977 · Фантастика</p>
        <div class="rating">★ 8.6 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/9E2y5Q7WlCVNEhP5GiVTjhEhx1o.jpg" alt="Заклятие">
    <div class="movie-info">
        <h3>Заклятие</h3>
        <p>2013 · Ужасы</p>
        <div class="rating">★ 7.5 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/3h1JZGDhZ8nzxdgvkxha0qBqi05.jpg" alt="Астрал">
    <div class="movie-info">
        <h3>Астрал</h3>
        <p>2010 · Ужасы</p>
        <div class="rating">★ 6.8 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/t6HIqrRAclMCA60NsSmeqe9RmNV.jpg" alt="Тихое место">
    <div class="movie-info">
        <h3>Тихое место</h3>
        <p>2018 · Ужасы</p>
        <div class="rating">★ 7.5 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/2uNW4WbgBXL25BAbXGLnLqX71Sw.jpg" alt="Сияние">
    <div class="movie-info">
        <h3>Сияние</h3>
        <p>1980 · Ужасы</p>
        <div class="rating">★ 8.4 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/4D8M6q7u6Z7VZ5u0lQ7uQ0Q0Q0.jpg" alt="Крик">
    <div class="movie-info">
        <h3>Крик</h3>
        <p>1996 · Ужасы</p>
        <div class="rating">★ 7.4 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/6oom5QYQ2yQTMJIbnvbkBL9cHo6.jpg" alt="Мальчишник в Вегасе">
    <div class="movie-info">
        <h3>Мальчишник в Вегасе</h3>
        <p>2009 · Комедия</p>
        <div class="rating">★ 7.7 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/7W0G3YECgDAfnuiHG91r8WqgIOe.jpg" alt="Маска">
    <div class="movie-info">
        <h3>Маска</h3>
        <p>1994 · Комедия</p>
        <div class="rating">★ 6.9 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/8W8i6i4f8Q6q2s5k9v3x1.jpg" alt="Один дома">
    <div class="movie-info">
        <h3>Один дома</h3>
        <p>1990 · Комедия</p>
        <div class="rating">★ 7.7 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg" alt="Мы — Миллеры">
    <div class="movie-info">
        <h3>Мы — Миллеры</h3>
        <p>2013 · Комедия</p>
        <div class="rating">★ 7.0 / 10</div>
    </div>
</div>

<div class="movie">
    <img src="https://image.tmdb.org/t/p/w500/2CAL2433ZeIihfX1Hb2139CX0pW.jpg" alt="1+1">
    <div class="movie-info">
        <h3>1+1</h3>
        <p>2011 · Комедия</p>
        <div class="rating">★ 8.5 / 10</div>
    </div>
</div>

    <p class="no-results" id="noResults">Ничего не найдено. Попробуйте изменить фильтры.</p>
    </div>
</main>

<footer id="about">
    © 2026 КИНОМИР — Учебный проект на Laravel 13
</footer>

</body>

<script>
  
const searchInput = document.getElementById('movieSearch');
const moviesContainer = document.querySelector('.movies');
const movies = Array.from(document.querySelectorAll('.movie'));
const originalOrder = movies.slice();
const sortFilter = document.getElementById('sortFilter');
const noResults = document.getElementById('noResults');

function getMovieData(movie) {
    const parts = movie.querySelector('.movie-info p').textContent.split('·').map(item => item.trim());
    const rating = parseFloat(
        movie.querySelector('.rating').textContent.replace(/[^\d.,]/g, '').replace(',', '.')
    );

    return {
        name: movie.querySelector('h3').textContent.trim(),
        year: parseInt(parts[0], 10),
        genre: parts[1],
        rating: rating
    };
}

function sortMovies() {
    const mode = sortFilter.value;
    let list = originalOrder.slice();

    if (mode !== 'default') {
        const [field, dir] = mode.split('-');
        const k = dir === 'asc' ? 1 : -1;

        list.sort((a, b) => {
            const A = getMovieData(a);
            const B = getMovieData(b);

            if (field === 'name') {
                return k * A.name.localeCompare(B.name, 'ru');
            }

            const diff = A[field] - B[field];
            return diff !== 0 ? k * diff : A.name.localeCompare(B.name, 'ru');
        });
    }

    list.forEach(movie => moviesContainer.insertBefore(movie, noResults));
}

// Годы в фильтре берутся из самих фильмов
const yearSelect = document.getElementById('yearFilter');
const years = [...new Set(movies.map(m => getMovieData(m).year))].sort((a, b) => b - a);
yearSelect.innerHTML = '<option value="all">Все годы</option>' +
    years.map(y => `<option value="${y}">${y}</option>`).join('');
const genreButtons = document.querySelectorAll('.genre-btn');

const yearFilter = document.getElementById('yearFilter');
const ratingFilter = document.getElementById('ratingFilter');

let selectedGenre = 'all';

function filterMovies() {
    const searchText = searchInput.value.toLowerCase().trim();
    const selectedYear = yearFilter.value;
    const minRating = Number(ratingFilter.value);

    let visibleCount = 0;

    movies.forEach(movie => {
        const name = movie.querySelector('h3').textContent.toLowerCase();
        const info = movie.querySelector('.movie-info p').textContent;

        const parts = info.split('·').map(item => item.trim());

        const year = parts[0];
        const genre = parts[1];

        const ratingText = movie.querySelector('.rating').textContent;
     const rating = parseFloat(
    ratingText.replace(/[^\d.,]/g, '').replace(',', '.')
);

        const matchesSearch = name.includes(searchText);
        const matchesGenre = selectedGenre === 'all' || genre === selectedGenre;
        const matchesYear = selectedYear === 'all' || year === selectedYear;
        const matchesRating = rating >= minRating;

        const visible = matchesSearch && matchesGenre && matchesYear && matchesRating;
        movie.style.display = visible ? '' : 'none';

        if (visible) {
            visibleCount++;
        }
    });

    noResults.style.display = visibleCount === 0 ? 'block' : 'none';
}

sortFilter.addEventListener('change', sortMovies);
searchInput.addEventListener('input', filterMovies);
yearFilter.addEventListener('change', filterMovies);
ratingFilter.addEventListener('change', filterMovies);

genreButtons.forEach(button => {
    button.addEventListener('click', function () {
        genreButtons.forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');

        selectedGenre = this.dataset.genre;
        filterMovies();
    });
});

</script>


</html>
<?php /**PATH C:\Users\admin\Desktop\Kinocatalog\resources\views/home.blade.php ENDPATH**/ ?>