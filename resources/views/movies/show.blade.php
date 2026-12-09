<!DOCTYPE html>
<html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $movie->title }} — KinoCatalog</title>
<style>*{box-sizing:border-box}body{margin:0;background:#0b0b0f;color:#fff;font-family:Arial,sans-serif}header{background:#111116;padding:20px 6%;display:flex;justify-content:space-between}a{color:#fff;text-decoration:none}.wrap{max-width:1100px;margin:30px auto;padding:0 20px}.hero{display:grid;grid-template-columns:280px 1fr;gap:30px;background:#17171d;padding:25px;border-radius:12px}.poster{width:100%;border-radius:8px}.muted{color:#aaa;line-height:1.7}.btn{display:inline-block;background:#e50914;color:#fff;border:0;padding:12px 18px;border-radius:6px;cursor:pointer;margin:8px 8px 8px 0}.section{margin-top:35px;background:#17171d;padding:25px;border-radius:10px}.review{border-bottom:1px solid #333;padding:15px 0}input,textarea,select{display:block;width:100%;margin:8px 0 15px;padding:12px;background:#0b0b0f;color:white;border:1px solid #444;border-radius:6px}.notice{padding:12px;background:#14532d;border-radius:6px;margin-bottom:15px}@media(max-width:650px){.hero{grid-template-columns:1fr}.poster{max-width:260px}}</style></head>
<body><header><strong style="color:#e50914;font-size:24px">KinoCatalog</strong><a href="/">← Каталог</a></header>
<main class="wrap">
@if(session('notice'))<div class="notice">{{ session('notice') }}</div>@endif
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
<section class="hero">
<img class="poster" src="{{ $movie->poster ?? 'https://placehold.co/500x750' }}" alt="{{ $movie->title }}">
<div><h1>{{ $movie->title }}</h1><p class="muted">{{ $movie->release_year }} · {{ $movie->genre }} · {{ $movie->country ?? 'Страна не указана' }} · {{ $movie->duration ? $movie->duration.' мин.' : 'Продолжительность не указана' }}</p>
<p>★ {{ number_format($movie->rating,1) }} @if($movie->is_premium)<span style="color:#e50914;font-weight:bold"> · PREMIUM</span>@else · Бесплатный фильм@endif</p>
<p class="muted">{{ $movie->description }}</p>
@if($movie->trailer_url)<a class="btn" target="_blank" rel="noopener" href="{{ $movie->trailer_url }}">Смотреть трейлер</a>@endif
<a class="btn" href="{{ route('movies.watch',$movie) }}">▶ Смотреть фильм</a>
@auth<form method="POST" action="{{ route('favorites.toggle',$movie) }}" style="display:inline">@csrf<button class="btn" type="submit">♡ Добавить / убрать из избранного</button></form>@else<a class="btn" href="{{ route('login') }}">Войти для избранного</a>@endauth
</div></section>
<section class="section"><h2>Отзывы</h2>
@auth
<form method="POST" action="{{ route('reviews.store',$movie) }}">@csrf
<label>Оценка (1–10)<select name="rating" required>@for($i=10;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}</option>@endfor</select></label>
<label>Комментарий<textarea name="comment" rows="4" required minlength="3" maxlength="3000"></textarea></label><button class="btn">Опубликовать отзыв</button>
</form>
@else<p class="muted"><a href="{{ route('login') }}">Войдите</a>, чтобы оставить отзыв.</p>@endauth
@forelse($movie->reviews as $review)
<div class="review"><strong>{{ $review->user->name }}</strong> · ★ {{ $review->rating }} · <span class="muted">{{ $review->created_at->format('d.m.Y') }}</span><p class="muted">{{ $review->comment }}</p>
@auth @if(auth()->id()===$review->user_id || auth()->user()->role==='admin')
<form method="POST" action="{{ route('reviews.destroy',$review) }}" onsubmit="return confirm('Удалить отзыв?')">@csrf @method('DELETE')<button class="btn">Удалить отзыв</button></form>
@endif @endauth
</div>
@empty<p class="muted">Пока нет отзывов.</p>@endforelse
</section></main></body></html>
