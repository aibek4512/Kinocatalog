<!DOCTYPE html>
<html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Редактировать фильм — KinoCatalog</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#0b0b0f;color:#fff;font-family:Arial,sans-serif}header{padding:22px 6%;background:#111116;display:flex;justify-content:space-between}header a{color:#fff;text-decoration:none}.logo{color:#e50914;font-weight:bold;font-size:24px}
main{max-width:760px;margin:35px auto;padding:0 20px}h1{margin-bottom:22px}form{background:#17171d;padding:25px;border-radius:10px;display:grid;gap:16px}label{display:grid;gap:8px;color:#ccc}input,textarea{width:100%;padding:12px;background:#0b0b0f;color:#fff;border:1px solid #38383f;border-radius:6px;font:inherit}.checkbox{display:flex;align-items:center;gap:10px}.checkbox input{width:auto}button{background:#e50914;color:#fff;border:0;border-radius:6px;padding:13px;cursor:pointer;font-weight:bold}.back{display:inline-block;margin-bottom:20px;color:#aaa}.error{color:#ff7373;font-size:13px}
</style></head><body>
<header><div class="logo">KinoCatalog Admin</div><a href="/">На сайт</a></header>
<main><a class="back" href="{{ route('admin.movies.index') }}">← К списку фильмов</a><h1>Редактировать фильм</h1>
@if($errors->any())<div class="error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form action="{{ route('admin.movies.update', $movie) }}" method="POST">@csrf
@method('PUT')
<label>Название фильма<input name="title" value="{{ old('title', $movie->title ?? '') }}" required maxlength="255"></label>
<label>Описание<textarea name="description" rows="5" required>{{ old('description', $movie->description ?? '') }}</textarea></label>
<label>Жанр<input name="genre" value="{{ old('genre', $movie->genre ?? '') }}" required></label>
<label>Год выпуска<input name="release_year" type="number" min="1888" max="2100" value="{{ old('release_year', $movie->release_year ?? '') }}" required></label>
<label>Рейтинг (0–10)<input name="rating" type="number" min="0" max="10" step="0.1" value="{{ old('rating', $movie->rating ?? '0') }}" required></label>
<label>Постер URL<input name="poster" type="url" value="{{ old('poster', $movie->poster ?? '') }}" placeholder="https://..."></label>
<label>Фоновое изображение URL<input name="backdrop" type="url" value="{{ old('backdrop', $movie->backdrop ?? '') }}"></label>
<label>Продолжительность (мин.)<input name="duration" type="number" min="1" value="{{ old('duration', $movie->duration ?? '') }}"></label>
<label>Страна<input name="country" value="{{ old('country', $movie->country ?? '') }}"></label>
<label>Ссылка на трейлер<input name="trailer_url" type="url" value="{{ old('trailer_url', $movie->trailer_url ?? '') }}"></label>
<label>Ссылка на видео (разрешённый контент)<input name="video_url" type="url" value="{{ old('video_url', $movie->video_url ?? '') }}"></label>
<label class="checkbox"><input type="checkbox" name="is_premium" value="1" {{ old('is_premium', $movie->is_premium ?? false) ? 'checked' : '' }}> Premium фильм</label>
<button type="submit">Сохранить изменения</button>
</form></main></body></html>
