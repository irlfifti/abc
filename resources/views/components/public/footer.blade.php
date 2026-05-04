<footer class="bg-black text-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="grid md:grid-cols-3 gap-8 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-6 h-6 bg-white rotate-45"></div>
                    <h4 class="text-lg font-bold">TechRepair</h4>
                </div>
                <p class="text-white/60 text-sm">
                    Профессиональный ремонт техники с 2015 года
                </p>
            </div>

            <div>
                <h4 class="font-bold mb-4">Навигация</h4>
                <div class="space-y-2">
                    <button
                        type="button"
                        onclick="document.getElementById('about')?.scrollIntoView({ behavior: 'smooth' })"
                        class="block text-white/60 hover:text-white transition text-sm"
                    >
                        О нас
                    </button>
                    <button
                        type="button"
                        onclick="document.getElementById('services')?.scrollIntoView({ behavior: 'smooth' })"
                        class="block text-white/60 hover:text-white transition text-sm"
                    >
                        Услуги
                    </button>
                    <button
                        type="button"
                        onclick="document.getElementById('contacts')?.scrollIntoView({ behavior: 'smooth' })"
                        class="block text-white/60 hover:text-white transition text-sm"
                    >
                        Контакты
                    </button>
                </div>
            </div>

            <div>
                <h4 class="font-bold mb-4">Контакты</h4>
                <div class="space-y-2 text-sm">
                    <a href="tel:+74951234567" class="block text-white/60 hover:text-white transition">
                        +7 (495) 123-45-67
                    </a>
                    <a href="mailto:info@techrepair.ru" class="block text-white/60 hover:text-white transition">
                        info@techrepair.ru
                    </a>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 pt-8">
            <p class="text-white/40 text-sm text-center">
                © 2026 TechRepair. Все права защищены.
            </p>
        </div>
    </div>
</footer>

