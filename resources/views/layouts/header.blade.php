<header class="flex justify-between items-center px-8 py-6 border-b border-slate-700">
    <!-- Logo -->
    <div class="flex items-center gap-3">
        <div class="text-2xl font-bold text-blue-400">
            <a href="/home">BlogHub</a>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex items-center gap-6">
        <a href="/search" class="nav-link text-slate-300 hover:text-blue-400">
            Поиск
        </a>
        <a href="/create" class="nav-link text-slate-300 hover:text-blue-400">
            Создать пост
        </a>
        <a href="/favorites" class="nav-link text-slate-300 hover:text-blue-400">
            Избранное
        </a>


        <!-- User Info -->
        <a href="/profile" class="nav-link text-slate-300 hover:text-blue-400">
            <div class="flex items-center gap-3 ml-4 pl-4 border-l border-slate-700">
                <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-bold">
                    {{ substr($name, 0, 1) }}
                </div>
                <span class="text-slate-200 font-medium">{{ $name }}</span>
            </div>
        </a>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="px-4 py-2 rounded-lg border border-red-400 text-red-400 hover:bg-red-400 hover:text-white transition"
            >
                Выйти
            </button>
        </form>
    </nav>
</header>
