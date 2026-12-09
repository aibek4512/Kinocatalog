<!DOCTYPE html>
<html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Просмотр — {{ $movie->title }}</title>
<style>body{margin:0;background:#0b0b0f;color:#fff;font-family:Arial;padding:25px}a{color:#fff}video{width:100%;max-height:80vh;background:#000;margin-top:20px}h1{color:#e50914}</style></head>
<body><a href="{{ route('movies.show',$movie) }}">← Назад к фильму</a><h1>{{ $movie->title }}</h1><video controls playsinline src="{{ $movie->video_url }}">Ваш браузер не поддерживает HTML5 видео.</video></body></html>
