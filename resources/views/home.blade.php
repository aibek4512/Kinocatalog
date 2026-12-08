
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
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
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
            height: 280px;
            object-fit: cover;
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

.extra-filters select {
    padding: 12px 18px;
    border-radius: 8px;
    border: 1px solid #444;
    background: #25252e;
    color: white;
    cursor: pointer;
    font-size: 14px;
}

    
        .movies {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
            gap: 22px;
            align-items: stretch;
        }
        .movie {
            min-width: 0;
            display: flex;
            flex-direction: column;
            background: #1d1d25;
            border: 1px solid #292933;
            border-radius: 12px;
            overflow: hidden;
            transition: transform .2s ease, border-color .2s ease;
        }
        .movie:hover {
            transform: translateY(-4px);
            border-color: #ff4747;
        }
        .movie-link {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
            color: inherit;
            text-decoration: none;
            cursor: pointer;
        }
        .movie-link img {
            display: block;
            width: 100%;
            height: 270px;
            object-fit: cover;
            object-position: center top;
            background: #111;
        }
        .movie-info {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 13px;
            background: #1d1d25;
        }
        .movie-info h3 {
            margin: 0 0 8px;
            font-size: 16px;
            line-height: 1.3;
            min-height: 2.6em;
        }
        .movie-info p {
            color: #aaa;
            font-size: 14px;
        }
        .rating {
            color: #ffc107;
            margin-top: 12px;
        }
        @media (max-width: 700px) {
            .movies { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 13px; }
            .movie-link img { height: 220px; }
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

</div>

</section>

<main id="movies">
    <h2 class="section-title">Популярные фильмы</h2>

    <div class="movies">

        <div class="movie">
            <a class="movie-link" href="/film/1">
<img src="https://image.tmdb.org/t/p/w500/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg" alt="Начало">
            <div class="movie-info">
                <h3>Начало</h3>
                <p>2010 · Фантастика</p>
                <div class="rating">★ 8.8 / 10</div>
            </div>
</a>
        </div>

        <div class="movie">
            <a class="movie-link" href="/film/2">
<img src="https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg" alt="Оппенгеймер">
            <div class="movie-info">
                <h3>Оппенгеймер</h3>
                <p>2023 · Драма</p>
                <div class="rating">★ 8.3 / 10</div>
            </div>
</a>
        </div>

        <div class="movie">
            <a class="movie-link" href="/film/3">
<img src="https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg" alt="Тёмный рыцарь">
            <div class="movie-info">
                <h3>Тёмный рыцарь</h3>
                <p>2008 · Боевик</p>
                <div class="rating">★ 9.0 / 10</div>
            </div>
</a>
        </div>

        <div class="movie">
            <a class="movie-link" href="/film/4">
<img src="https://image.tmdb.org/t/p/w500/5KCVkau1HEl7ZzfPsKAPM0sMiKc.jpg" alt="Интерстеллар">
            <div class="movie-info">
                <h3>Интерстеллар</h3>
                <p>2014 · Фантастика</p>
                <div class="rating">★ 8.7 / 10</div>
            </div>
</a>
        </div>

<div class="movie">
    <a class="movie-link" href="/film/5">
<img src="https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg" alt="Матрица">
    <div class="movie-info">
        <h3>Матрица</h3>
        <p>1999 · Фантастика</p>
        <div class="rating">★ 8.7 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/6">
<img src="https://image.tmdb.org/t/p/w500/ty8TGRuvJLPUmAR1H1nRIsgwvim.jpg" alt="Гладиатор">
    <div class="movie-info">
        <h3>Гладиатор</h3>
        <p>2000 · Боевик</p>
        <div class="rating">★ 8.5 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/7">
<img src="https://image.tmdb.org/t/p/w500/q6y0Go1tsGEsmtFryDOJo3dEmqu.jpg" alt="Побег из Шоушенка">
    <div class="movie-info">
        <h3>Побег из Шоушенка</h3>
        <p>1994 · Драма</p>
        <div class="rating">★ 9.3 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/8">
<img src="https://image.tmdb.org/t/p/w500/8VG8fDNiy50H4FedGwdSVUPoaJe.jpg" alt="Зелёная миля">
    <div class="movie-info">
        <h3>Зелёная миля</h3>
        <p>1999 · Драма</p>
        <div class="rating">★ 9.0 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/9">
<img src="https://image.tmdb.org/t/p/w500/udDclJoHjfjb8Ekgsd4FDteOkCU.jpg" alt="Джокер">
    <div class="movie-info">
        <h3>Джокер</h3>
        <p>2019 · Драма</p>
        <div class="rating">★ 8.4 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/10">
<img src="https://image.tmdb.org/t/p/w500/or06FN3Dka5tukK1e9sl16pB3iy.jpg" alt="Мстители: Финал">
    <div class="movie-info">
        <h3>Мстители: Финал</h3>
        <p>2019 · Боевик</p>
        <div class="rating">★ 8.4 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/11">
<img src="https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg" alt="Человек-паук: Нет пути домой">
    <div class="movie-info">
        <h3>Человек-паук: Нет пути домой</h3>
        <p>2021 · Боевик</p>
        <div class="rating">★ 8.2 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/12">
<img src="data:image/jpeg;base64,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" alt="Интерстеллар">
    <div class="movie-info">
        <h3>Начало времён</h3>
        <p>2023 · Фантастика</p>
        <div class="rating">★ 7.5 / 10</div>
    </div>
</a>
</div>

<!-- Фильм 1 -->
<div class="movie">
    <a class="movie-link" href="/film/13">
<img src="https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg" alt="Паразиты">
    <div class="movie-info">
        <h3>Паразиты</h3>
        <p>2019 · Драма</p>
        <div class="rating">★ 8.5 / 10</div>
    </div>
</a>
</div>

<!-- Фильм 2 -->
<div class="movie">
    <a class="movie-link" href="/film/14">
<img src="https://image.tmdb.org/t/p/w500/d5NXSklXo0qyIYkgV94XAgMIckC.jpg" alt="Дюна">
    <div class="movie-info">
        <h3>Дюна</h3>
        <p>2021 · Фантастика</p>
        <div class="rating">★ 8.0 / 10</div>
    </div>
</a>
</div>

<!-- Фильм 3 -->
<div class="movie">
    <a class="movie-link" href="/film/15">
<img src="https://image.tmdb.org/t/p/w500/9xjZS2rlVxm8SFx8kPC3aIGCOYQ.jpg" alt="Титаник">
    <div class="movie-info">
        <h3>Титаник</h3>
        <p>1997 · Драма</p>
        <div class="rating">★ 7.9 / 10</div>
    </div>
</a>
</div>

<!-- Фильм 4 -->
<div class="movie">
    <a class="movie-link" href="/film/16">
<img src="data:image/jpeg;base64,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" alt="Аватар">
    <div class="movie-info">
        <h3>Аватар</h3>
        <p>2009 · Фантастика</p>
        <div class="rating">★ 7.9 / 10</div>
    </div>
</a>
</div>



<!-- Фильм 7 -->
<div class="movie">
    <a class="movie-link" href="/film/19">
<img src="https://image.tmdb.org/t/p/w500/5OPg6M0yHr21Ovs1fni2H1xpKuF.jpg" alt="Властелин колец">
    <div class="movie-info">
        <h3>Властелин колец</h3>
        <p>2001 · Фантастика</p>
        <div class="rating">★ 8.9 / 10</div>
    </div>
</a>
</div>

<!-- Фильм 8 -->
<div class="movie">
    <a class="movie-link" href="/film/20">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR1Bk1aLNbfZ0GwVks9v1WMuJuXTwchP8SDR183ckOdjQ&s=10" alt="Очень плохие мамочки">
    <div class="movie-info">
        <h3>Очень плохие мамочки</h3>
        <p>2016 · Комедия</p>
        <div class="rating">★ 6.2 / 10</div>
    </div>
</a>
</div>

<!-- Фильм 9 -->
<div class="movie">
    <a class="movie-link" href="/film/21">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQEyFQlzKl-QA0TM1XWXzttZj0zuogPe8MgITZNHSxJJw&s=10" alt="Оно">
    <div class="movie-info">
        <h3>Оно</h3>
        <p>2017 · Ужасы</p>
        <div class="rating">★ 7.3 / 10</div>
    </div>
</a>
</div>

<!-- Фильм 10 -->
<div class="movie">
    <a class="movie-link" href="/film/22">
<img src="https://image.tmdb.org/t/p/w500/8UlWHLMpgZm9bx6QYh0NFoq67TZ.jpg" alt="Чудо-женщина">
    <div class="movie-info">
        <h3>Чудо-женщина</h3>
        <p>2017 · Боевик</p>
        <div class="rating">★ 7.4 / 10</div>
    </div>
</a>
</div>

<!-- Фильм 11 -->
<div class="movie">
    <a class="movie-link" href="/film/23">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ-vNwM9MQQEt1BkzTby_O4cUyA6ORIwG0CTO4P8wI-HA&s" alt="Джентльмены">
    <div class="movie-info">
        <h3>Джентльмены</h3>
        <p>2019 · Комедия</p>
        <div class="rating">★ 7.8 / 10</div>
    </div>
</a>
</div>

<!-- Фильм 12 -->
<div class="movie">
    <a class="movie-link" href="/film/24">
<img src="https://image.tmdb.org/t/p/w500/6FfCtAuVAW8XJjZ7eWeLibRLWTw.jpg" alt="Звёздные войны">
    <div class="movie-info">
        <h3>Звёздные войны</h3>
        <p>1977 · Фантастика</p>
        <div class="rating">★ 8.6 / 10</div>
    </div>
</a>
</div>

<!-- ===== УЖАСЫ ===== -->

<div class="movie">
    <a class="movie-link" href="/film/25">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRFFWgFfsGRhLfDaiLjfNBSpqSYtmpuNaYsQQ0k8XN-Wg&s" alt="Заклятие">
    <div class="movie-info">
        <h3>Заклятие</h3>
        <p>2013 · Ужасы</p>
        <div class="rating">★ 7.5 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/26">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTcLFATdm-OEUzBLG4hiGgY-eycGM21v8l7on4OMLvvBg&s=10" alt="Астрал">
    <div class="movie-info">
        <h3>Астрал</h3>
        <p>2010 · Ужасы</p>
        <div class="rating">★ 6.8 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/27">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQlITcricZ148offe8SzKDYlHsH7TfeIpf20uR9mugsYA&s=10" alt="Тихое место">
    <div class="movie-info">
        <h3>Тихое место</h3>
        <p>2018 · Ужасы</p>
        <div class="rating">★ 7.5 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/28">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ_b_w8WSPmowqRucpDK54erhX7bnyOM3c9a_GlF3J6Dg&s=10" alt="Сияние">
    <div class="movie-info">
        <h3>Сияние</h3>
        <p>1980 · Ужасы</p>
        <div class="rating">★ 8.4 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/29">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTC69mRsC-LOgJR4alxK618SMieMQynadOhxhY3nEqFiQ&s" alt="Крик">
    <div class="movie-info">
        <h3>Крик</h3>
        <p>1996 · Ужасы</p>
        <div class="rating">★ 7.4 / 10</div>
    </div>
</a>
</div>

<!-- ===== КОМЕДИИ ===== -->

<div class="movie">
    <a class="movie-link" href="/film/30">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTgEOsDzgF8UdRZ-QswYU9K0XkhOeByQ0NM_s85GVeu7g&s=10" alt="Мальчишник в Вегасе">
    <div class="movie-info">
        <h3>Мальчишник в Вегасе</h3>
        <p>2009 · Комедия</p>
        <div class="rating">★ 7.7 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/31">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQY_AFt9v-rwJtFMtQ3wPwcj-EJlCU0-AjW0tWPhQE25A&s=10" alt="Маска">
    <div class="movie-info">
        <h3>Маска</h3>
        <p>1994 · Комедия</p>
        <div class="rating">★ 6.9 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/32">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRQh64GDtQh_CTQyxqXOoQaixdWTsVlRiRanFXJf65jOw&s" alt="Один дома">
    <div class="movie-info">
        <h3>Один дома</h3>
        <p>1990 · Комедия</p>
        <div class="rating">★ 7.7 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/33">
<img src="data:image/webp;base64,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" alt="Мы — Миллеры">
    <div class="movie-info">
        <h3>Мы — Миллеры</h3>
        <p>2013 · Комедия</p>
        <div class="rating">★ 7.0 / 10</div>
    </div>
</a>
</div>

<div class="movie">
    <a class="movie-link" href="/film/34">
<img src="data:image/webp;base64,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" alt="1+1">
    <div class="movie-info">
        <h3>1+1</h3>
        <p>2011 · Комедия</p>
        <div class="rating">★ 8.5 / 10</div>
    </div>
</a>
</div>

    </div>
</main>

<footer id="about">
    © 2026 КИНОМИР — Учебный проект на Laravel 13
</footer>

</body>

<script>
  
const searchInput = document.getElementById('movieSearch');
const movies = document.querySelectorAll('.movie');
const genreButtons = document.querySelectorAll('.genre-btn');

const yearFilter = document.getElementById('yearFilter');
const ratingFilter = document.getElementById('ratingFilter');

let selectedGenre = 'all';

function filterMovies() {
    const searchText = searchInput.value.toLowerCase().trim();
    const selectedYear = yearFilter.value;
    const minRating = Number(ratingFilter.value);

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

        movie.style.display =
            matchesSearch && matchesGenre && matchesYear && matchesRating
                ? ''
                : 'none';
    });
}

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
