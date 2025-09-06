<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('about.title') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
    </script>
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-br from-white via-blue-50 to-purple-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 text-gray-800 dark:text-gray-100 transition-all">

    {{-- Navbar --}}
    @include('partials.pageNavbar')

    <!-- About Content -->
    <main class="flex-grow py-20 px-6 text-center">
        <div class="max-w-4xl mx-auto animate-fade-in-up">
            <h1 class="text-4xl font-bold text-blue-600 dark:text-blue-400 mb-6">{{ __('about.heading', ['name' => 'MyShop']) }}</h1>
            <p class="text-lg text-gray-600 dark:text-gray-300 mb-4 leading-relaxed">
                {{ __('about.description1') }}
            </p>
            <p class="text-lg text-gray-600 dark:text-gray-300 mb-4 leading-relaxed">
                {{ __('about.description2') }}
            </p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center text-sm text-gray-500 dark:text-gray-400 py-6">
       {!! __('about.footer', ['year' => date('Y')]) !!}
    </footer>

    <!-- Animations -->
    <style>
        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>

    <!-- Dark Mode Toggle -->
    <script>
        function toggleDark() {
            document.documentElement.classList.toggle('dark');
        }
    </script>
</body>
</html>
