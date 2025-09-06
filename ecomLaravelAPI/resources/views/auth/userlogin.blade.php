<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
    </script>
    <style>
        @keyframes slide-in {
            from { opacity: 0; transform: translateX(100%); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-slide-in {
            animation: slide-in 0.5s ease-out;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-400 via-blue-400 to-purple-500 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 text-gray-800 dark:text-gray-100 min-h-screen">

     {{-- Navbar --}}
    @include('partials.pageNavbar')

    <!-- Login Box -->
    <div class="flex items-center justify-center py-10 px-4">
        <div class="bg-white dark:bg-gray-800 shadow-2xl rounded-xl p-8 max-w-md w-full animate-slide-in">
            <h2 class="text-3xl font-bold text-green-600 dark:text-green-400 mb-6 text-center">User Login</h2>

            {{-- Success and error messages --}}
            @if(session('success'))
                <div class="mb-4 text-green-600 dark:text-green-400">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 text-red-600 dark:text-red-400">{{ $errors->first() }}</div>
            @endif

            {{-- Login Form --}}
            <form action="{{ route('userlogin') }}" method="POST" class="space-y-4">
                @csrf
                <input type="email" name="email" placeholder="User Email"
                    class="w-full p-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400" required>

                <input type="password" name="password" placeholder="Password"
                    class="w-full p-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400" required>

                <button class="w-full bg-green-500 hover:bg-green-600 transition text-white font-semibold py-2 rounded-lg">
                    Login as User
                </button>
            </form>

            {{-- OTP Verification Form --}}
            @if(session('otp_user_id'))
                <form method="POST" action="{{ url('/verify-otp') }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="text" name="otp" placeholder="Enter OTP" required
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 transition text-white font-semibold py-2 rounded-lg">
                        Verify OTP
                    </button>
                </form>
            @endif

            <div class="mt-4 text-center text-sm">
                <a href="{{ route('adminlogin') }}" class="text-blue-500 dark:text-blue-300 hover:underline">Login as Admin</a> |
                <a href="{{ route('register') }}" class="text-blue-500 dark:text-blue-300 hover:underline">Create an Account</a> |
                <a href="{{ route('password.request') }}" class="text-blue-500 dark:text-blue-300 hover:underline">Forgot Password?</a>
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
