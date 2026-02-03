@extends('layouts.auth')

@section('title', 'Регистрация')
@section('subtitle', 'Создайте аккаунт BlogHub')

@section('form')
    <form method="POST" action="/register" class="space-y-4">
        @csrf

        <input
            type="text"
            name="name"
            placeholder="Имя"
            class="w-full p-3 rounded-lg bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            class="w-full p-3 rounded-lg bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        <input
            type="password"
            name="password"
            placeholder="Пароль"
            class="w-full p-3 rounded-lg bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        <input
            type="password"
            name="password_confirmation"
            placeholder="Подтвердите пароль"
            class="w-full p-3 rounded-lg bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        <button
            type="submit"
            class="w-full bg-blue-600 py-3 rounded-lg hover:bg-blue-500 transition font-semibold"
        >
            Зарегистрироваться
        </button>

        <p class="text-center text-slate-400 text-sm">
            Уже есть аккаунт?
            <a href="/login" class="text-blue-400 hover:underline">Войти</a>
        </p>

        @if ($errors->any())
            <div class="mb-4 p-4 rounded-lg bg-red-500/20 border border-red-500/40">
                <ul class="text-red-300 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </form>
@endsection
