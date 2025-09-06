<header class="bg-white dark:bg-gray-800 shadow sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col md:flex-row justify-between items-center gap-4">

        <a href="{{ url(app()->getLocale() . '/') }}" class="text-2xl font-bold text-blue-600 dark:text-blue-400">MyShop</a>

        <div class="flex items-center space-x-6">
            <a href="{{ url(app()->getLocale() . '/') }}" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 transition">{{ __('welcome.home') }}</a>
            <a href="{{ url(app()->getLocale() . '/about') }}" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 transition">{{ __('welcome.about') }}</a>
            <a href="{{ url(app()->getLocale() . '/login') }}" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 transition">{{ __('welcome.login') }}</a>
            <a href="{{ url(app()->getLocale() . '/register') }}" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 transition">{{ __('welcome.register') }}</a>
            <a href="{{ url(app()->getLocale() . '/contact') }}" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 transition">{{ __('welcome.contact') }}</a>

            <button onclick="toggleDark()" class="flex items-center gap-2 px-3 py-2 bg-gray-200 dark:bg-gray-700 text-sm rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                <img src="{{ asset('img/darkmode.png') }}" alt="Dark Mode" class="w-6 h-6 object-contain">
            </button>

            @php
                $currentLocale = app()->getLocale();
                $segments = request()->segments();
                $currentRoute = '/' . implode('/', array_slice($segments, 1));
            @endphp

            <div class="relative inline-block text-left">
                <button onclick="toggleLangMenu()" class="flex items-center gap-2 px-4 py-2 border rounded bg-white dark:bg-gray-900">
                    <img src="https://flagcdn.com/h20/{{ $currentLocale == 'en' ? 'us' : ($currentLocale == 'hi' ? 'in' : $currentLocale) }}.png"
                         class="w-5 h-5 rounded-full" alt="flag" />
                    {{ strtoupper($currentLocale) }}
                    <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.25 7L10 11.75 14.75 7H5.25z"/>
                    </svg>
                </button>

                <div id="lang-menu" class="hidden absolute right-0 z-10 mt-2 w-44 bg-white dark:bg-gray-800 border rounded shadow-lg">
                    @foreach (['en' => 'us', 'de' => 'de', 'es' => 'es', 'ru' => 'ru', 'hi' => 'in'] as $locale => $flag)
                        <a href="/{{ $locale }}{{ $currentRoute ? '/' . ltrim($currentRoute, '/') : '' }}"
                           class="flex items-center px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <img src="https://flagcdn.com/h20/{{ $flag }}.png" class="w-5 h-5 rounded-full mr-2" alt="{{ $locale }}">
                            {{ strtoupper($locale) }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    function toggleLangMenu() {
        const menu = document.getElementById('lang-menu');
        menu.classList.toggle('hidden');
    }

    document.addEventListener('click', function (e) {
        const menu = document.getElementById('lang-menu');
        const isInside = e.target.closest('[onclick="toggleLangMenu()"]') || e.target.closest('#lang-menu');
        if (!isInside) {
            menu?.classList.add('hidden');
        }
    });
</script>
