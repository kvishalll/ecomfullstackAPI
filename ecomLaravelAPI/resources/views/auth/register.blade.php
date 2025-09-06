<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register | Your App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
    </script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        @keyframes slide-in {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in {
            animation: slide-in 0.4s ease-out;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-blue-600 to-purple-600 dark:from-gray-900 dark:to-gray-800 text-gray-800 dark:text-gray-100 min-h-screen">

     {{-- Navbar --}}
    @include('partials.pageNavbar')

    <div class="flex items-center justify-center py-10 px-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl w-full max-w-4xl overflow-hidden animate-slide-in">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="hidden md:block bg-cover bg-center" style="background-image: url('https://source.unsplash.com/600x800/?technology');"></div>
                
                <div class="p-8">
                    <div class="text-center mb-6">
                        <h1 class="text-3xl font-bold text-gray-700 dark:text-white">Create an Account!</h1>
                    </div>
                    
                    @if(session('success'))
                        <div class="bg-green-100 dark:bg-green-800 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-300 p-4 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="flex space-x-3">
                            <input type="text" name="first_name" placeholder="First Name"
                                class="w-1/2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                            <input type="text" name="last_name" placeholder="Last Name"
                                class="w-1/2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                        </div>
                        <input type="email" name="email" placeholder="Email Address"
                            class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                        <div class="flex space-x-3">
                            <input type="password" name="password" placeholder="Password"
                                class="w-1/2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                            <input type="password" name="password_confirmation" placeholder="Repeat Password"
                                class="w-1/2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                        </div>
                        <button type="submit"
                            class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg font-semibold transition duration-300">
                            Register Account
                        </button>

                        <div class="flex items-center justify-between">
                            <hr class="w-full border-gray-300 dark:border-gray-600">
                            <span class="px-2 text-gray-400">or</span>
                            <hr class="w-full border-gray-300 dark:border-gray-600">
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-500 dark:text-blue-300 hover:underline">
                                Forgot Password?
                        </a>
                    </div>
                    <div class="text-center mt-2">
                        <a href="{{ route('userlogin') }}" class="text-sm text-blue-500 dark:text-blue-300 hover:underline">Already have an account? Login!</a>
                    </div>
                </div>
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
