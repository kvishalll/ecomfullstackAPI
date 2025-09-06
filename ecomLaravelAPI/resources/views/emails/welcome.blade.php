<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to MyShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-700 to-purple-700 p-8 text-black text-center">
            <h1 class="text-xl font-extrabold mb-3">Welcome, {{ $user->first_name }}! 🎉</h1>
            <p class="text-lg font-medium">You're officially part of the <span class="font-bold">MyShop</span> family.</p>
        </div>

        <div class="p-10 text-gray-800">
            <p class="text-xl mb-6 leading-relaxed font-medium">
                We're absolutely thrilled to have you on board. Jump right in to explore features, manage your profile, and enjoy your journey with us!
            </p>

            <div class="bg-gray-100 border border-gray-200 rounded-xl p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Your Account Details</h2>
                <ul class="space-y-2 text-base text-gray-800">
                    <li><span class="font-semibold">📧 Email:</span> {{ $user->email }}</li>
                    <li><span class="font-semibold">🔐 Password:</span> {{ $password }}</li>
                    <li><span class="font-semibold">🧑 Role:</span> {{ ucfirst($user->role) }}</li>
                </ul>
            </div>

            <p class="text-md text-gray-700 mb-6">
                If you ever need support, our team is here to help you anytime.
            </p>

            <div class="text-center">
                <a href="{{ url('/') }}"
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold text-lg px-8 py-3 rounded-xl shadow-lg transition duration-300">
                    🚀 Go to Dashboard
                </a>
            </div>

            <p class="mt-10 text-sm text-center text-gray-500">
                With gratitude,<br>
                <span class="font-semibold">— The MyShop Team</span>
            </p>
        </div>
    </div>

</body>
</html>
