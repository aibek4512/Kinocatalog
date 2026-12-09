
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kinocatalog — Мир кино</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0b0b0f;
            color: #ffffff;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 7%;
            background: #111116;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #e50914;
        }

        nav {
            display: flex;
            gap: 25px;
        }

        nav a {
            color: #cccccc;
            text-decoration: none;
            transition: 0.3s;
        }

        nav a:hover {
            color: #e50914;
        }

        .auth a {
            text-decoration: none;
            margin-left: 15px;
            color: white;
        }

        .register {
            background: #e50914;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .hero {
            min-height: 450px;
            padding: 100px 7%;
            background:
                linear-gradient(to right, #0b0b0f 20%, rgba(11,11,15,0.7)),
                url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
        }

        .hero h1 {
            font-size: 52px;
            max-width: 600px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            color: #cccccc;
            max-width: 500px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .hero button {
            background: #e50914;
            border: none;
            color: white;
            padding: 14px 28px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .section {
            padding: 50px 7%;
        }

        .section h2 {
            font-size: 30px;
            margin-bottom: 30px;
        }

        .movies {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 25px;
        }

        .movie-card {
            background: #17171d;
            border-radius: 10px;
            overflow: hidden;
            transition: 0.3s;
        }

        .movie-card:hover {
            transform: translateY(-8px);
        }

        .movie-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }

        .movie-info {
            padding: 15px;
        }

        .movie-info h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .movie-info p {
            color: #aaaaaa;
            font-size: 14px;
        }

        .rating {
            color: #ffc107;
            margin-top: 10px;
        }

        footer {
            text-align: center;
            padding: 30px;
            background: #111116;
            color: #777777;
            margin-top: 40px;
        }

        @media (max-width: 700px) {
            header {
                flex-direction: column;
                gap: 20px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero h1 {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">KinoCatalog</div>

    <nav>
        <a href="/">Главная</a>
        <a href="#movies">Фильмы</a>
        <a href="#popular">Популярное</a>
    </nav>

    <div class="auth">
        @auth
            <a href="{{ route('dashboard') }}">Кабинет</a>
            <a href="{{ route('favorites.index') }}">Избранное</a>
            <a href="{{ route('subscription.index') }}">Premium</a>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.movies.index') }}">Админ-панель</a>
            @endif
        @else
            <a href="{{ route('login') }}">Войти</a>
            <a href="{{ route('register') }}" class="register">Регистрация</a>
        @endauth
    </div>
</header>

<section class="hero">
    <h1>Открой для себя мир кино</h1>

    <p>
        Исследуй лучшие фильмы, находи новые истории,
        выбирай любимые жанры и создавай свою коллекцию.
    </p>

    <button onclick="document.getElementById('movies').scrollIntoView({behavior: 'smooth'})">
        Смотреть фильмы
    </button>
</section>

<section class="section" id="movies">
    <h2>Популярные фильмы</h2>
<form action="{{ route('home') }}" method="GET" style="margin-bottom:30px;display:flex;flex-wrap:wrap;gap:10px;">
    <input name="search" value="{{ request('search') }}" placeholder="Название, жанр или страна" style="padding:12px;background:#17171d;color:white;border:1px solid #333;border-radius:6px;">
    <select name="genre" style="padding:12px;background:#17171d;color:white;border:1px solid #333;border-radius:6px;">
        <option value="">Все жанры</option>
        @foreach($genres as $genre)<option value="{{ $genre }}" @selected(request('genre') == $genre)>{{ $genre }}</option>@endforeach
    </select>
    <select name="release_year" style="padding:12px;background:#17171d;color:white;border:1px solid #333;border-radius:6px;">
        <option value="">Все годы</option>
        @foreach($years as $year)<option value="{{ $year }}" @selected(request('release_year') == $year)>{{ $year }}</option>@endforeach
    </select>
    <select name="type" style="padding:12px;background:#17171d;color:white;border:1px solid #333;border-radius:6px;">
        <option value="">Все типы</option><option value="free" @selected(request('type')=='free')>Бесплатные</option><option value="premium" @selected(request('type')=='premium')>Premium</option>
    </select>
    <select name="sort" style="padding:12px;background:#17171d;color:white;border:1px solid #333;border-radius:6px;">
        <option value="newest" @selected(request('sort','newest')=='newest')>Новые в каталоге</option><option value="rating" @selected(request('sort')=='rating')>По рейтингу</option><option value="year" @selected(request('sort')=='year')>По году</option><option value="title" @selected(request('sort')=='title')>По названию</option>
    </select>
    <button type="submit" style="background:#e50914;color:white;border:0;padding:12px 20px;border-radius:6px;cursor:pointer;">Применить</button>
    <a href="{{ route('home') }}" style="padding:12px;color:#ccc;">Сбросить</a>
</form>
    <div class="movies">

      @forelse ($movies as $movie)
    <a href="{{ route('movies.show', $movie) }}" class="movie-card" style="text-decoration:none;color:inherit;display:block;">
        <img
            src="{{ $movie->poster ?? 'https://placehold.co/500x750/17171d/ffffff?text=No+Poster' }}"
            alt="{{ $movie->title }}"
        >

        <div class="movie-info">
            <h3>{{ $movie->title }} @if($movie->is_premium) <span style="color:#e50914;font-size:12px;">PREMIUM</span> @endif</h3>

            <p>{{ $movie->release_year }} · {{ $movie->genre }}</p>

            <div class="rating">
                ★ {{ number_format($movie->rating, 1) }}
            </div>
        </div>
    </a>
@empty
    <p>Фильмы пока не добавлены.</p>
@endforelse
    </div>
</section>

<section class="section" id="popular">
    <h2>Почему Kinocatalog?</h2>
    <p style="color: #aaaaaa; line-height: 1.8;">
        Удобный поиск фильмов, информация о жанрах, рейтингах,
        годах выпуска и возможность создать собственную коллекцию.
    </p>
</section>

<footer>
    © 2026 Kinocatalog. Все права защищены.
</footer>

</body>
</html>
