<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogHub — Главная</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.style')
</head>
@include('layouts.header')
<body class="min-h-screen text-white">

<!-- Header -->


<!-- Контент профиля -->
<main class="max-w-5xl mx-auto mt-8 p-6 bg-white bg-opacity-80 rounded-xl shadow-lg">

    <!-- Данные пользователя -->
    <div class="flex items-center space-x-6 mb-8">

        <div class="w-20 h-20 rounded-full bg-blue-500 flex items-center justify-center font-bold">
             {{ substr($name, 0, 1) }}
        </div>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">{{ $name }}</h1>
            <p class="text-gray-600">{{ $email }}</p>
            <p class="mt-2 text-gray-700 font-medium">Постов: {{ $posts->count() }}</p>
        </div>
    </div>

    <!-- Лента постов пользователя -->
    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Мои посты</h2>

    @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <div class="p-4 bg-gray-100 rounded-xl shadow-md post-card transition-transform duration-300">
                    <h3 class="font-semibold text-lg mb-2">{{ $post->title ?? 'Без заголовка' }}</h3>
                    <p class="text-gray-700">{{ $post->content }}</p>

                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-700">У вас пока нет постов.</p>
    @endif

</main>

</body>
</html>
