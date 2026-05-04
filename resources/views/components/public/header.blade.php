<header
    x-data="{ menuOpen: false }"
    class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-black/5"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-black rotate-45"></div>
                <h1 class="text-xl font-bold tracking-tight">TechRepair</h1>
            </div>

            <nav class="hidden md:flex items-center gap-8">
                <button
                    type="button"
                    @click="document.getElementById('about')?.scrollIntoView({ behavior: 'smooth' })"
                    class="text-sm hover:text-black/60 transition"
                >
                    О нас
                </button>
                <button
                    type="button"
                    @click="document.getElementById('services')?.scrollIntoView({ behavior: 'smooth' })"
                    class="text-sm hover:text-black/60 transition"
                >
                    Услуги
                </button>
                <button
                    type="button"
                    @click="document.getElementById('contacts')?.scrollIntoView({ behavior: 'smooth' })"
                    class="text-sm hover:text-black/60 transition"
                >
                    Контакты
                </button>
                <a href="/admin" class="text-sm text-black/40 hover:text-black/60 transition">Админ</a>
            </nav>

            <button type="button" @click="menuOpen = !menuOpen" class="md:hidden p-2">
                <div class="w-5 h-px bg-black mb-1"></div>
                <div class="w-5 h-px bg-black mb-1"></div>
                <div class="w-5 h-px bg-black"></div>
            </button>
        </div>

        <nav x-show="menuOpen" x-transition class="md:hidden py-4 border-t border-black/5">
            <button
                type="button"
                @click="document.getElementById('about')?.scrollIntoView({ behavior: 'smooth' }); menuOpen = false"
                class="block py-2 text-sm hover:text-black/60 transition"
            >
                О нас
            </button>
            <button
                type="button"
                @click="document.getElementById('services')?.scrollIntoView({ behavior: 'smooth' }); menuOpen = false"
                class="block py-2 text-sm hover:text-black/60 transition"
            >
                Услуги
            </button>
            <button
                type="button"
                @click="document.getElementById('contacts')?.scrollIntoView({ behavior: 'smooth' }); menuOpen = false"
                class="block py-2 text-sm hover:text-black/60 transition"
            >
                Контакты
            </button>
            <a href="/admin" class="block py-2 text-sm text-black/40 hover:text-black/60 transition">Админ</a>
        </nav>
    </div>
</header>

