<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создать пост — BlogHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.style')
</head>
<body class="min-h-screen text-white">

<!-- Header -->
@include('layouts.header')

<!-- Main Content -->
<main class="max-w-3xl mx-auto px-6 py-8">

    <!-- Page Title -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-2">Создать новый пост</h1>
        <p class="text-slate-400">Поделитесь своими мыслями с миром</p>
    </div>

    <!-- Form -->
    <form action="{{ route('postStore', ) }}" method="POST" class="space-y-6">
        @csrf

        <!-- Title Input -->
        <div class="form-card rounded-xl p-6">
            <label for="title" class="block text-sm font-medium text-slate-300 mb-3">
                Заголовок поста *
            </label>
            <input
                type="text"
                id="title"
                name="title"
                required
                placeholder="Введите заголовок..."
                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition"
                value="{{ old('title') }}"
            >
            @error('title')
            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Content Textarea -->
        <div class="form-card rounded-xl p-6">
            <label for="content" class="block text-sm font-medium text-slate-300 mb-3">
                Содержание *
            </label>
            <textarea
                id="content"
                name="content"
                required
                placeholder="Расскажите свою историю..."
                rows="12"
                class="w-full px-4 py-3 rounded-lg bg-slate-800/50 border border-slate-600
                text-white placeholder-slate-500 focus:outline-none focus:border-blue-500
                transition resize-none">{{ old('content') }}</textarea>
            @error('content')
            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
            <button
                type="submit"
                class="flex-1 px-8 py-4 bg-blue-600 rounded-xl text-lg font-semibold hover:bg-blue-500 transition"
            >
                📤 Опубликовать пост
            </button>

            <a
                href="/home"
                class="px-8 py-4 bg-slate-700 rounded-xl text-lg font-semibold hover:bg-slate-600 transition"
            >
                Отмена
            </a>
        </div>

    </form>

    <!-- Tips -->
    <div class="mt-8 form-card rounded-xl p-6 border-green-500/20">
        <h3 class="font-semibold mb-3 text-green-400 flex items-center gap-2">
            💡 Советы для хорошего поста
        </h3>
        <ul class="text-sm text-slate-300 space-y-2">
            <li>• Используйте понятный и привлекательный заголовок</li>
            <li>• Разбивайте текст на абзацы для лучшей читаемости</li>
            <li>• Проверьте текст на ошибки перед публикацией</li>
            <li>• Будьте искренними и делитесь своими мыслями</li>
        </ul>
    </div>

</main>

<!-- Footer -->
<footer class="text-center text-slate-500 py-6 text-sm mt-12 border-t border-slate-800">
    © 2026 BlogHub · Социальная сеть для блогеров
</footer>

</body>
</html>
