<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление фильмами — KinoCatalog</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:Arial,sans-serif;background:#0b0b0f;color:#fff}
        header{background:#111116;padding:22px 6%;display:flex;justify-content:space-between;align-items:center}
        .logo{color:#e50914;font-size:26px;font-weight:bold}
        header a{color:white;text-decoration:none}
        .container{padding:40px 6%}
        h1{margin-bottom:10px}.subtitle{color:#999;margin-bottom:30px}
        .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;gap:15px}
        .add-btn{background:#e50914;color:white;padding:12px 20px;border-radius:6px;text-decoration:none}
        .table-wrapper{overflow-x:auto;background:#17171d;border-radius:10px}
        table{width:100%;border-collapse:collapse;min-width:750px}
        th,td{padding:16px;text-align:left;border-bottom:1px solid #292930}
        th{color:#aaa;font-size:13px;text-transform:uppercase}td{font-size:14px}
        .poster{width:55px;height:75px;object-fit:cover;border-radius:5px}
        .rating{color:#ffc107}.edit-btn{background:#2563eb;color:white;padding:8px 12px;border-radius:5px;text-decoration:none}
        .delete-btn{background:#e50914;color:white;padding:8px 12px;border-radius:5px;border:0;cursor:pointer}
        .actions{display:flex;gap:8px}.success{background:#14532d;padding:15px;border-radius:6px;margin-bottom:20px}
        .empty{text-align:center;color:#999;padding:30px}.pagination{margin-top:25px}
        .pagination nav{display:flex;justify-content:space-between;color:#bbb}.pagination a,.pagination span{padding:6px 10px}
        @media(max-width:700px){.top{flex-direction:column;align-items:flex-start}}
    </style>
</head>
<body>
<header><div class="logo">KinoCatalog Admin</div><a href="/">← Вернуться на сайт</a></header>
<div class="container">
    <h1>Управление фильмами</h1>
    <p class="subtitle">Добавление, редактирование и удаление фильмов каталога.</p>
    <div class="top"><h2>Список фильмов</h2><a href="{{ route('admin.movies.create') }}" class="add-btn">+ Добавить фильм</a></div>
    @if(session('success'))<div class="success">{{ session('success') }}</div>@endif
    <div class="table-wrapper">
        <table>
            <thead><tr><th>Постер</th><th>Название</th><th>Жанр</th><th>Год</th><th>Рейтинг</th><th>Тип</th><th>Действия</th></tr></thead>
            <tbody>
            @forelse($movies as $movie)
                <tr>
                    <td><img class="poster" src="{{ $movie->poster ?? 'https://placehold.co/100x150' }}" alt="{{ $movie->title }}"></td>
                    <td>{{ $movie->title }}</td><td>{{ $movie->genre }}</td><td>{{ $movie->release_year }}</td>
                    <td class="rating">★ {{ number_format($movie->rating,1) }}</td>
                    <td>{{ $movie->is_premium ? 'Premium' : 'Бесплатный' }}</td>
                    <td><div class="actions">
                        <a href="{{ route('admin.movies.edit',$movie) }}" class="edit-btn">Изменить</a>
                        <form action="{{ route('admin.movies.destroy',$movie) }}" method="POST" onsubmit="return confirm('Удалить этот фильм?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="delete-btn">Удалить</button>
                        </form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">Фильмы пока не добавлены.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $movies->links() }}</div>
</div>
</body>
</html>
