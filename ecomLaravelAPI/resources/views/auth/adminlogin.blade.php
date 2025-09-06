<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
    </script>
    <style>
        @keyframes slide-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in {
            animation: slide-in 0.5s ease-out;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 text-gray-800 dark:text-gray-100 min-h-screen">

     {{-- Navbar --}}
    @include('partials.pageNavbar')

    <div class="flex items-center justify-center py-12 px-4">
        <div class="bg-white dark:bg-gray-800 shadow-2xl rounded-xl p-8 max-w-md w-full animate-slide-in">
            <h2 class="text-3xl font-bold text-indigo-600 dark:text-indigo-400 mb-6 text-center">Admin Login</h2>

            {{-- Error messages --}}
            @if(session('error'))
                <div class="bg-red-100 dark:bg-red-800 text-red-700 dark:text-red-300 p-2 rounded mb-3 text-sm text-center">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-100 dark:bg-red-800 text-red-700 dark:text-red-300 p-2 rounded mb-3 text-sm text-center">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('adminlogin') }}" method="POST" class="space-y-4">
                @csrf
                <input type="email" name="email" placeholder="Admin Email"
                    class="w-full p-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400" required>

                <input type="password" name="password" placeholder="Password"
                    class="w-full p-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400" required>

                <button class="w-full bg-indigo-500 hover:bg-indigo-600 transition text-white font-semibold py-2 rounded-lg">
                    Login as Admin
                </button>
            </form>

            <div class="mt-4 text-center text-sm">
                <a href="{{ route('userlogin') }}" class="text-blue-500 dark:text-blue-300 hover:underline">Login as User</a>
            </div>
        </div>
    </div>

    <script>
        function toggleDark() {
            document.documentElement.classList.toggle('dark');
        }
    </script>

</body>
</html>
