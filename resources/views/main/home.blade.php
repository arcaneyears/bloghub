<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogHub — Главная</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.style')
</head>

<body class="min-h-screen text-white">

<!-- Header -->

@include('layouts.header')

<!-- Main Content -->
<main class="max-w-4xl mx-auto px-6 py-8">

    <!-- Welcome Block -->
    <div class="mb-8 p-6 rounded-xl bg-slate-800/40 border border-blue-500/20">
        <h1 class="text-3xl font-bold mb-2">
            Привет, <span class="text-blue-400">{{ $name }}</span>! 👋
        </h1>
        <p class="text-slate-400">
            Добро пожаловать в твою персональную ленту
        </p>
    </div>

    <!-- Posts Feed -->
    <div class="space-y-6">

        <!-- Post 1 -->
        @foreach($posts as $post)
        <article class="post-card rounded-xl p-6 backdrop-blur-sm">
            <!-- Post Header -->
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center font-bold text-lg">
                    {{substr($post->author,0,1)}}
                </div>
                <div>
                    <p class="font-semibold text-white">{{$post->author}}</p>
                    <p class="text-sm text-slate-400">{{$post->created_at}}</p>
                </div>
            </div>

            <!-- Post Content -->
            <h2 class="text-xl font-bold mb-3 text-white">{{$post->title}}
            </h2>
            <p class="text-slate-300 leading-relaxed mb-4 break-words">

                {{$post->content}}

            </p>

            <!-- Post Stats -->
            <div class="flex items-center gap-6 pt-4 border-t border-slate-700">
                <form action="{{ route('posts.like', $post) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="stat-icon flex items-center gap-2 text-slate-400 hover:text-red-400"
                    >
                        ❤️ <span class="font-medium">{{ $post->likes }}</span>
                    </button>
                </form>


                <a href="{{ route('posts.show', $post->id) }}"
                   class="stat-icon flex items-center gap-2 text-slate-400 hover:text-blue-400">
                    <span>💬</span>
                    @php

                    @endphp
                    <span class="font-medium">{{ $post->comments()->count() }}</span>
                </a>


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

        @endforeach
    </div>

</main>

<!-- Footer -->
<footer class="text-center text-slate-500 py-6 text-sm mt-12 border-t border-slate-800">
    © 2026 BlogHub · Социальная сеть для блогеров
</footer>

</body>
</html>
