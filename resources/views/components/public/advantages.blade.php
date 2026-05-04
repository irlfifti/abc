@php
    $advantages = [
        ['icon' => '', 'title' => 'Быстро', 'text' => 'Срочный ремонт за 1-2 часа'],
        ['icon' => '', 'title' => 'Качество', 'text' => 'Гарантия 6 месяцев на все работы'],
        ['icon' => '', 'title' => 'Честная цена', 'text' => 'Без скрытых доплат'],
        ['icon' => '', 'title' => 'Опыт', 'text' => 'Более 10000 выполненных ремонтов'],
    ];
@endphp

<section class="py-24 px-4 sm:px-6 lg:px-8 bg-black text-white">
    <div class="max-w-7xl mx-auto">
        <div class="mb-16">
            <h3 class="text-4xl font-bold mb-4">Почему выбирают нас</h3>
            <div class="w-20 h-1 bg-white"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
            @foreach ($advantages as $index => $advantage)
                <div class="flex gap-6 items-start {{ $index % 2 === 1 ? 'md:pl-12' : '' }}">
                    <div class="text-4xl flex-shrink-0 mt-1">{{ $advantage['icon'] }}</div>
                    <div class="flex-1">
                        <h4 class="text-2xl font-bold mb-2">{{ $advantage['title'] }}</h4>
                        <p class="text-white/70">{{ $advantage['text'] }}</p>
                        @if ($index % 2 === 0)
                            <div class="w-12 h-px bg-white/20 mt-4"></div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

