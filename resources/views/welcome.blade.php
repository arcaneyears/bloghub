<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>VK — социальная сеть</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: radial-gradient(circle at top, #1e3a8a, #020617);
        }
    </style>
</head>
<body class="min-h-screen text-white flex flex-col">

<!-- Header -->
<header class="flex justify-between items-center px-8 py-6">
    <div class="text-2xl font-bold text-blue-400">
        BlogHub
    </div>

    <div class="flex gap-4">
        <a
            href="/login"
            class="px-4 py-2 rounded-lg border border-blue-400 text-blue-400 hover:bg-blue-400 hover:text-black transition"
        >
            Войти
        </a>

        <a
            href="/register"
            class="px-4 py-2 rounded-lg bg-blue-500 hover:bg-blue-400 transition"
        >
            Регистрация
        </a>
    </div>
</header>

<!-- Main -->
<main class="flex-1 flex flex-col items-center justify-center text-center px-4">
    <h1 class="text-5xl font-extrabold mb-6">
        Добро пожаловать в BlogHub
    </h1>

    <p class="text-lg text-slate-300 max-w-xl mb-10">
        Общайся с друзьями, делись моментами,
        создавай сообщества и будь на связи.
    </p>

    <div class="flex gap-4">
        <a
            href="/register"
            class="px-8 py-4 bg-blue-600 rounded-xl text-lg font-semibold hover:bg-blue-500 transition"
        >
            Начать сейчас
        </a>

        <a
            href="/login"
            class="px-8 py-4 border border-slate-400 rounded-xl text-lg hover:bg-slate-800 transition"
        >
            У меня уже есть аккаунт
        </a>
    </div>
</main>

<!-- Footer -->
<footer class="text-center text-slate-500 py-6 text-sm">
    © {{ date('Y') }} BlogHub · Социальная сеть
</footer>

</body>
</html>
