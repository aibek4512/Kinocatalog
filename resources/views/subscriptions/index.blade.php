<!DOCTYPE html>
<html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Premium — KinoCatalog</title>
<style>body{margin:0;background:#0b0b0f;color:#fff;font-family:Arial;padding:25px}main{max-width:800px;margin:30px auto}a{color:#fff}.card{background:#17171d;border:1px solid #333;border-radius:12px;padding:25px;margin:15px 0}.btn{background:#e50914;color:white;border:0;padding:12px 18px;border-radius:6px;cursor:pointer}select{background:#0b0b0f;color:white;padding:12px;border:1px solid #444;margin:12px 0}</style></head>
<body><a href="/">← Kinocatalog</a><main><h1 style="color:#e50914">KinoCatalog Premium</h1><p>Доступ к премиальным фильмам. Для учебного проекта активация тестовая: реального списания средств нет.</p>
@if(session('success'))<div class="card">{{ session('success') }}</div>@endif
@if(session('notice'))<div class="card">{{ session('notice') }}</div>@endif
@if($subscription)<div class="card"><h2>Подписка активна</h2><p>Тариф: {{ $subscription->plan }}</p><p>Действует до: {{ $subscription->end_date->format('d.m.Y') }}</p></div>
@else<div class="card"><h2>Выберите план</h2><form method="POST" action="{{ route('subscription.activate') }}">@csrf
<select name="plan" required><option value="month">1 месяц</option><option value="quarter">3 месяца</option><option value="year">12 месяцев</option></select><br><button class="btn">Активировать тестовую подписку</button></form></div>@endif
</main></body></html>
