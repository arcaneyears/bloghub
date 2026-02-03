<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} — BlogHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.style')
</head>
<body class="min-h-screen text-white">

<!-- Header -->
@include('layouts.header')

<!-- Main Content -->
<main class="max-w-4xl mx-auto px-6 py-8">

    <!-- Back Button -->
    <a href="/home" class="inline-flex items-center gap-2 text-slate-400 hover:text-blue-400 mb-6 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Назад к ленте
    </a>

    <!-- Post Content -->
    <article class="rounded-xl p-8 border border-blue-500/20 mb-8" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(10px);">
        <!-- Post Header -->
        <div class="flex items-center gap-3 mb-6">
            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center font-bold text-xl">
                {{ substr($post->user->name ?? 'A', 0, 1) }}
            </div>
            <div>
                <p class="font-semibold text-white text-lg">{{ $post->user->name ?? 'Автор' }}</p>
                <p class="text-sm text-slate-400">{{ $post->created_at->diffForHumans() }}</p>
            </div>
        </div>

        <!-- Post Title -->
        <h1 class="text-4xl font-bold mb-6 text-white">{{ $post->title }}</h1>

        <!-- Post Content -->
        <div class="text-slate-300 leading-relaxed text-lg whitespace-pre-wrap">
            {{ $post->content }}
        </div>

        <!-- Post Stats -->
        <div class="flex items-center gap-6 mt-8 pt-6 border-t border-slate-700">
            <form action="{{ route('posts.like', $post) }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="stat-icon flex items-center gap-2 text-slate-400 hover:text-red-400"
                >
                    ❤️ <span class="font-medium">{{ $post->likes }}</span>
                </button>
            </form>

            <div class="flex items-center gap-2 text-slate-400">
                <span class="text-xl">💬</span>
                <span class="font-medium">{{ $post->comments()->count() }} комментариев</span>
            </div>

            @php($userId = session('user_id'))
            @if(DB::table('favorites')
                ->where('user_id', $userId)
                ->where('post_id', $post->id)
                ->exists())

                <form action="{{ route('posts.favorite', $post) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="stat-icon flex items-center gap-2 text-slate-400 hover:text-yellow-400"
                    >
                        🔖 <span class="font-medium">Сохранено</span>
                    </button>
                </form>

            @else
                <form action="{{ route('posts.favorite', $post) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="stat-icon flex items-center gap-2 text-slate-400 hover:text-yellow-400"
                    >
                        🔖 <span class="font-medium">Сохранить</span>
                    </button>
                </form>
            @endif
        </div>
    </article>

    <!-- Comments Section -->
    <div class="rounded-xl p-6 border border-blue-500/20" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(10px);">
        <h2 class="text-2xl font-bold mb-6 text-white">Комментарии</h2>

        <!-- Add Comment Form -->
        <form action="{{ route('comments.store', $post->id) }}" method="POST" class="mb-8">
            @csrf
            <textarea
                name="content"
                required
                placeholder="Оставить комментарий..."
                rows="3"
                class="w-full p-4 rounded-lg bg-slate-800/50 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition resize-none"
            ></textarea>

            @error('content')
            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror

            <button type="submit" class="mt-3 px-6 py-2 bg-blue-600 rounded-lg hover:bg-blue-500 transition font-semibold">
                Отправить
            </button>
        </form>

        <!-- Comments List -->
        @if($comments->count() > 0)
            <div class="space-y-4">
                @foreach($comments->whereNull('parent_id') as $comment)
                    @include('posts.comment', [
                        'comment' => $comment,
                        'level' => 0,
                        'post' => $post
                    ])
                @endforeach
            </div>
        @else
            <div class="text-center py-12 text-slate-400">
                <div class="text-4xl mb-3">💬</div>
                <p>Комментариев пока нет. Будьте первым!</p>
            </div>
        @endif
    </div>

</main>

<!-- Footer -->
<footer class="text-center text-slate-500 py-6 text-sm mt-12 border-t border-slate-800">
    © 2026 BlogHub · Социальная сеть для блогеров
</footer>

</body>
</html>
