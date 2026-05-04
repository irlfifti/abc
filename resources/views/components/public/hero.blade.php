<section class="min-h-screen pt-16 flex items-center relative overflow-hidden">
    <div
        class="absolute inset-0 bg-[linear-gradient(to_right,#00000005_1px,transparent_1px),linear-gradient(to_bottom,#00000005_1px,transparent_1px)] bg-[size:4rem_4rem]"
    ></div>

    <div class="absolute top-0 right-0 w-1/2 h-full bg-black/[0.02] -skew-x-12 translate-x-1/4"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <div class="space-y-4">
                    <div class="w-12 h-1 bg-black"></div>
                    <h2 class="text-5xl sm:text-6xl lg:text-7xl font-bold leading-tight tracking-tight">
                        Ремонт<br />техники<br />любой<br />сложности
                    </h2>
                </div>

                <p class="text-lg text-black/60 max-w-md">
                    Профессиональная диагностика и ремонт. Гарантия качества и оперативные сроки.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button
                        type="button"
                        onclick="document.getElementById('contacts')?.scrollIntoView({ behavior: 'smooth' })"
                        class="px-8 py-4 bg-black text-white font-medium hover:bg-black/90 transition"
                    >
                        Оставить заявку
                    </button>
                    <a
                        href="tel:+74951234567"
                        class="px-8 py-4 border border-black font-medium hover:bg-black/5 transition text-center"
                    >
                        +7 (495) 123-45-67
                    </a>
                </div>
            </div>

            <div class="hidden md:flex items-center justify-center relative">
                <div class="w-64 h-64 border border-black/10 rotate-45 absolute"></div>
                <div class="w-48 h-48 border border-black/20 rotate-45 absolute"></div>
                <div class="w-32 h-32 bg-black rotate-45"></div>
            </div>
        </div>
    </div>
</section>

