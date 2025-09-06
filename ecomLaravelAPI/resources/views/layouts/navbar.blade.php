    <header class="bg-white dark:bg-gray-800 shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-blue-600 dark:text-blue-400">MyShop</a>
            <div class="flex items-center space-x-6">
                <a href="{{ url('/') }}" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 transition">Home</a>
                <a href="{{ route('userlogin') }}" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 transition">Login</a>
                <a href="{{ route('register') }}" class="text-gray-700 dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400 transition">Register</a>
                <button onclick="toggleDark()" class="ml-4 flex items-center gap-3 px-3 py-2 bg-gray-200 dark:bg-gray-700 text-sm rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    <img src="{{ asset('img/darkmode.png') }}" alt="Dark Mode" class="w-6 h-6 object-contain">
                </button>


            </div>
        </div>
    </header>
