@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-black/[0.02] px-4">
        <div class="w-full max-w-md">
            <a
                href="/"
                class="mb-8 text-sm text-black/60 hover:text-black flex items-center gap-2"
            >
                ← Назад на сайт
            </a>

            <div class="bg-white border border-black/10 p-8">
                <h2 class="text-2xl font-bold mb-6">Вход в админ-панель</h2>
                <form method="post" action="#" class="space-y-4">
                    @csrf
                    <input
                        type="email"
                        placeholder="Email"
                        class="w-full px-4 py-3 border border-black/20 focus:border-black outline-none"
                    />
                    <input
                        type="password"
                        placeholder="Пароль"
                        class="w-full px-4 py-3 border border-black/20 focus:border-black outline-none"
                    />
                    <button
                        type="submit"
                        class="w-full px-6 py-3 bg-black text-white font-medium hover:bg-black/90"
                    >
                        Войти
                    </button>
    
                </form>
            </div>
        </div>
    </div>
@endsection

