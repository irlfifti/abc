@php
    $reviews = [
        ['name' => 'Алексей М.', 'text' => 'Быстро починили iPhone, отличный сервис!', 'rating' => 5],
        ['name' => 'Мария К.', 'text' => 'Заменили экран на ноутбуке за пару часов. Рекомендую!', 'rating' => 5],
        ['name' => 'Дмитрий С.', 'text' => 'Профессиональный подход, адекватные цены.', 'rating' => 5],
    ];
@endphp

<section class="py-24 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="mb-16 text-right">
            <h3 class="text-4xl font-bold mb-4">Отзывы клиентов</h3>
            <div class="w-20 h-1 bg-black ml-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($reviews as $index => $review)
                @php
                    $extraClass = '';
                    if ($index === 1) {
                        $extraClass = 'md:-mt-8';
                    } elseif ($index === 2) {
                        $extraClass = 'md:mt-8';
                    }
                @endphp
                <div class="bg-black/[0.02] p-8 border-t-2 border-black {{ $extraClass }}">
                    <div class="flex gap-1 mb-4">
                        @for ($i = 0; $i < $review['rating']; $i++)
                            <span class="text-black">★</span>
                        @endfor
                    </div>
                    <p class="text-black/70 mb-6 italic">"{{ $review['text'] }}"</p>
                    <p class="font-bold">{{ $review['name'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

