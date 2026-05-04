@php
    $contacts = [
        'address' => 'г. Москва, ул. Ленина, д. 15',
        'phone' => '+7 (495) 123-45-67',
        'email' => 'info@techrepair.ru',
        'schedule' => 'Пн-Пт: 9:00-20:00, Сб-Вс: 10:00-18:00',
    ];
@endphp

<section id="contacts" class="py-24 px-4 sm:px-6 lg:px-8 bg-black/[0.02]">
    <div class="max-w-7xl mx-auto">
        <div class="mb-16">
            <h3 class="text-4xl font-bold mb-4">Контакты</h3>
            <div class="w-20 h-1 bg-black"></div>
        </div>

        <div class="grid md:grid-cols-2 gap-12 lg:gap-20">
            <div class="space-y-8">
                <div class="border-l-2 border-black pl-6">
                    <h4 class="font-bold mb-2">Адрес</h4>
                    <p class="text-black/70">{{ $contacts['address'] }}</p>
                </div>

                <div class="border-l-2 border-black pl-6">
                    <h4 class="font-bold mb-2">Телефон</h4>
                    <a
                        href="tel:+74951234567"
                        class="text-black/70 hover:text-black"
                    >
                        {{ $contacts['phone'] }}
                    </a>
                </div>

                <div class="border-l-2 border-black pl-6">
                    <h4 class="font-bold mb-2">Email</h4>
                    <a
                        href="mailto:info@techrepair.ru"
                        class="text-black/70 hover:text-black"
                    >
                        {{ $contacts['email'] }}
                    </a>
                </div>

                <div class="border-l-2 border-black pl-6">
                    <h4 class="font-bold mb-2">График работы</h4>
                    <p class="text-black/70">{{ $contacts['schedule'] }}</p>
                </div>
            </div>

            <div>
                <form method="post" action="#" class="space-y-6">
                    @csrf
                    <div>
                        <input
                            type="text"
                            name="name"
                            placeholder="Ваше имя"
                            required
                            class="w-full px-6 py-4 border border-black/20 focus:border-black outline-none transition"
                        />
                    </div>

                    <div>
                        <input
                            type="email"
                            name="email"
                            placeholder="Email"
                            required
                            class="w-full px-6 py-4 border border-black/20 focus:border-black outline-none transition"
                        />
                    </div>

                    <div>
                        <textarea
                            name="message"
                            placeholder="Сообщение"
                            required
                            rows="5"
                            class="w-full px-6 py-4 border border-black/20 focus:border-black outline-none transition resize-none"
                        ></textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full px-8 py-4 bg-black text-white font-medium hover:bg-black/90 transition disabled:opacity-50"
                    >
                        Отправить заявку
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

