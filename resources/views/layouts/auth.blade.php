
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') — BlogHub</title>

<script src="https://cdn.tailwindcss.com"></script>
<style>
    body {
        background: linear-gradient(to bottom right, #1e3a8a, #020617);
    }
</style>
</head>
<body class="min-h-screen flex items-center justify-center text-white">

<div class="w-full max-w-md bg-slate-900 rounded-2xl shadow-xl p-8 space-y-6">

    <div class="text-center">
        <h1 class="text-3xl font-bold text-blue-400 mb-2">BlogHub</h1>
        <p class="text-slate-400">@yield('subtitle')</p>
    </div>

    <!-- Форма -->
    @yield('form')

    <div class="text-center text-slate-400 text-sm">
        &copy; {{ date('Y') }} BlogHub — Социальная сеть
    </div>
</div>

</body>
</html>
