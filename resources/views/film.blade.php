<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $film['title'] }} — КиноМир</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{background:#101014;color:#f5f5f7;font-family:Arial,sans-serif;min-height:100vh}
        header{height:74px;padding:0 8%;display:flex;align-items:center;justify-content:space-between;background:#18181f;border-bottom:1px solid #292933}
        .logo{font-size:26px;font-weight:800;color:#ff4747;text-decoration:none}
        nav a{color:#ddd;text-decoration:none}
        .wrap{max-width:1120px;margin:0 auto;padding:36px 24px 54px}
        .back{display:inline-block;color:#bdbdc7;text-decoration:none;margin-bottom:28px}.back:hover{color:#fff}
        .hero{display:grid;grid-template-columns:260px 1fr;gap:34px;align-items:start}
        .poster{width:100%;aspect-ratio:2/3;object-fit:cover;border-radius:12px;box-shadow:0 14px 35px #0008}
        h1{font-size:clamp(28px,4vw,42px);margin:4px 0 14px}
        .meta{color:#aaa;margin-bottom:18px}.rating{color:#ffc107;font-weight:bold;margin-bottom:20px}
        .description{color:#c5c5cc;line-height:1.7;max-width:720px}
        .player{margin-top:38px;background:#050507;border:1px solid #292933;border-radius:14px;min-height:420px;display:flex;align-items:center;justify-content:center;text-align:center;padding:30px}
        .lock{font-size:48px;margin-bottom:14px}.player h2{font-size:24px;margin-bottom:12px}.player p{color:#aaa;line-height:1.6;margin-bottom:22px}
        .subscribe{display:inline-block;background:#ff4747;color:white;text-decoration:none;padding:14px 25px;border-radius:8px;font-weight:bold}.subscribe:hover{background:#e63838}
        footer{text-align:center;padding:26px;color:#888;background:#18181f}
        @media(max-width:700px){.hero{grid-template-columns:1fr}.poster{max-width:240px}.player{min-height:300px}header{padding:0 5%}}
    </style>
</head>
<body>
<header><a class="logo" href="/">КИНОМИР</a><nav><a href="/">Главная</a></nav></header>
<main class="wrap">
    <a class="back" href="/#movies">← Назад к фильмам</a>
    <section class="hero">
        <img class="poster" src="{{ $film['poster'] }}" alt="Постер фильма {{ $film['title'] }}">
        <div>
            <h1>{{ $film['title'] }}</h1>
            <div class="meta">{{ $film['year'] }} · {{ $film['genre'] }}</div>
            <div class="rating">★ {{ $film['rating'] }} / 10</div>
            <p class="description">Откройте для себя историю фильма «{{ $film['title'] }}». Насладитесь захватывающим сюжетом, атмосферой и яркими персонажами. Страница фильма содержит информацию о картине и доступ к просмотру по подписке.</p>
        </div>
    </section>
    <section class="player" aria-label="Плеер фильма, доступен по подписке">
        <div><div class="lock">🔒</div><h2>Для просмотра нужна подписка</h2>
        <p>Оформите подписку КиноМир и получите доступ к просмотру фильма «{{ $film['title'] }}» в высоком качестве.</p>
        <a class="subscribe" href="#subscription" onclick="alert('Подписка пока демонстрационная. Оплата не подключена.'); return false;">Оформить подписку</a></div>
    </section>
</main>
<footer>© 2026 КИНОМИР — Учебный проект на Laravel 13</footer>
</body>
</html>
