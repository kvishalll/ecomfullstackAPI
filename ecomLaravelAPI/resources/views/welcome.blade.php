<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('welcome.title') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
    </script>
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-br from-white via-blue-50 to-purple-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 text-gray-800 dark:text-gray-100 transition-all">

    @include('partials.pageNavbar')

    <main class="flex-grow py-20 px-6 text-center">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
            <div class="text-left px-4 animate-fade-in-up">
                <h1 class="text-5xl font-extrabold leading-tight text-gray-900 dark:text-white mb-6">
                    {{ __('welcome.heading', ['name' => 'MyShop']) }}
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-6">
                    {{ __('welcome.description') }}
                </p>
                <div class="flex gap-4 flex-wrap mt-6">
                    <a href="{{ route('userlogin') }}"
                       class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold shadow hover:bg-blue-700 transition">
                        {{ __('welcome.login_btn') }}
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-6 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-blue-600 dark:text-white rounded-lg font-semibold shadow hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                        {{ __('welcome.register_btn') }}
                    </a>
                </div>
            </div>

            <div class="hidden md:block animate-fade-in-right">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRnT2Z-7wJC5Fg_6awJckx-d1rZRvoN0IqJJQ&s" alt="Shopping Illustration" class="w-full max-w-md mx-auto">
            </div>
        </div>
    </main>

    <footer class="text-center text-sm text-gray-500 dark:text-gray-400 py-6">
        {!! __('welcome.footer', ['year' => date('Y')]) !!}
    </footer>

    <style>
        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out;
        }

        .animate-fade-in-right {
            animation: fadeInRight 1s ease-out;
        }

        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInRight {
            0% { opacity: 0; transform: translateX(30px); }
            100% { opacity: 1; transform: translateX(0); }
        }
    </style>

    <script>
        function toggleDark() {
            document.documentElement.classList.toggle('dark');
        }
    </script>
</body>
</html>
