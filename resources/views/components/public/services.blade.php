@php
    $services = [
        [
            'id' => '1',
            'name' => 'Ремонт смартфонов',
            'description' => 'Замена экрана, батареи, восстановление после воды',
            'price' => 'от 1500 ₽',
            'icon' => 'phone',
        ],
        [
            'id' => '2',
            'name' => 'Ремонт ноутбуков',
            'description' => 'Чистка, замена комплектующих, устранение перегрева',
            'price' => 'от 2000 ₽',
            'icon' => 'laptop',
        ],
        [
            'id' => '3',
            'name' => 'Ремонт планшетов',
            'description' => 'Замена дисплея, разъемов зарядки, кнопок',
            'price' => 'от 1800 ₽',
            'icon' => 'tablet',
        ],
        [
            'id' => '4',
            'name' => 'Ремонт умных часов',
            'description' => 'Замена стекла, батареи, настройка',
            'price' => 'от 1200 ₽',
            'icon' => 'watch',
        ],
        [
            'id' => '5',
            'name' => 'Восстановление данных',
            'description' => 'Извлечение данных с поврежденных устройств',
            'price' => 'от 3000 ₽',
            'icon' => 'database',
        ],
        [
            'id' => '6',
            'name' => 'Чистка от вирусов',
            'description' => 'Удаление вредоносного ПО, оптимизация системы',
            'price' => 'от 1000 ₽',
            'icon' => 'shield',
        ],
    ];
@endphp

<section id="services" class="py-24 px-4 sm:px-6 lg:px-8 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="mb-16 text-center md:text-left">
            <h3 class="text-4xl font-bold mb-4">Наши услуги</h3>
            <div class="w-20 h-1 bg-black mx-auto md:mx-0"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($services as $index => $service)
                @php
                    $extraClass = '';
                    if ($index % 3 === 1) {
                        $extraClass = 'md:mt-12';
                    } elseif ($index % 3 === 2) {
                        $extraClass = 'md:mt-24';
                    }
                @endphp
                <div
                    class="group relative border border-black/10 p-8 hover:border-black transition-all duration-300 {{ $extraClass }}"
                >
                    <div class="text-5xl mb-6">
                        @php($icon = $service['icon'])
                        <x-dynamic-component :component="'icons.' . $icon" />
                    </div>
                    <h4 class="text-xl font-bold mb-3">{{ $service['name'] }}</h4>
                    <p class="text-black/60 mb-4 text-sm leading-relaxed">{{ $service['description'] }}</p>
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-lg">{{ $service['price'] }}</span>
                        <div
                            class="w-8 h-8 border border-black/20 rotate-45 group-hover:bg-black transition-colors"
                        ></div>
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-0 h-1 bg-black group-hover:w-full transition-all duration-300"
                    ></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

