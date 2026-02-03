<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Избранное — BlogHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.style')
</head>
<body class=" text-white min-h-screen flex flex-col">

<!-- Header -->
@include('layouts.header')

<!-- Main Content -->
<main class="max-w-6xl mx-auto px-6 py-8 flex-1">

    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-2">Избранные посты</h1>
        <p class="text-slate-400">Сохраненные публикации, которые вам понравились</p>
    </div>

    @if($favoritePosts->count() > 0)
        <!-- Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($favoritePosts as $post)
                <article class="post-card rounded-xl p-6 backdrop-blur-sm">
                    <!-- Post Header -->
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center font-bold text-sm">
                            {{ substr($post->author ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <p class="font-semibold text-white text-sm">{{ $post->author ?? 'Автор' }}</p>
                            <p class="text-xs text-slate-400">{{ $post->created_at ?? 'Недавно' }}</p>
                        </div>
                    </div>

                    <!-- Post Title -->
                    <h3 class="font-bold text-lg mb-3 text-white line-clamp-2">
                        {{ $post->title ?? 'Без заголовка' }}
                    </h3>

                    <!-- Post Content -->
                    <p class="text-slate-300 text-sm leading-relaxed mb-4 line-clamp-3">
                        {{ $post->content }}
                    </p>

                    <!-- Post Actions -->
{{--                    <div class="flex items-center justify-between pt-4 border-t border-slate-700">--}}
{{--                        <a href="/posts/{{ $post->id }}" class="text-blue-400 hover:text-blue-300 text-sm font-medium transition">--}}
{{--                            Читать полностью →--}}
{{--                        </a>--}}

{{--                        <form action="{{ route('favorites.remove', $post->id) }}" method="POST">--}}
{{--                            @csrf--}}
{{--                            @method('DELETE')--}}
{{--                            <button--}}
{{--                                type="submit"--}}
{{--                                class="text-red-400 hover:text-red-300 text-sm font-medium transition"--}}
{{--                            >--}}
{{--                                ❤️ Убрать--}}
{{--                            </button>--}}
{{--                        </form>--}}
{{--                    </div>--}}
                </article>
            @endforeach
        </div>



    @else
        <!-- Empty State -->
        <div class="text-center py-16 rounded-xl border border-slate-700" style="background: rgba(15, 23, 42, 0.6);">
            <div class="text-6xl mb-4">📚</div>
            <h2 class="text-2xl font-bold mb-2">Пока ничего не сохранено</h2>
            <p class="text-slate-400 mb-6">Добавляйте посты в избранное, чтобы не потерять их</p>
            <a
                href="/home"
                class="inline-block px-6 py-3 bg-blue-600 rounded-lg hover:bg-blue-500 transition font-semibold"
            >
                Посмотреть ленту
            </a>
        </div>
    @endif

</main>

<!-- Footer -->
<footer class="text-center text-slate-500 py-6 text-sm border-t border-slate-800">
    © 2026 BlogHub · Социальная сеть для блогеров
</footer>

</body>
</html>
