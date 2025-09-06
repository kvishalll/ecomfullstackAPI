<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('contact.title') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-purple-100 dark:from-gray-900 dark:to-gray-800 text-gray-800 dark:text-gray-100 min-h-screen flex flex-col">

    @include('partials.pageNavbar')

    <main class="flex-grow py-16 px-6">
        <div class="max-w-5xl mx-auto bg-white dark:bg-gray-900 rounded-2xl shadow-xl overflow-hidden md:grid md:grid-cols-2">
            <div class="bg-gradient-to-tr from-blue-600 to-purple-700 p-10 text-white flex flex-col justify-center space-y-6">
                <h2 class="text-3xl font-bold">{{ __('contact.get_in_touch') }}</h2>
                <p>{{ __('contact.subtext') }}</p>
                <ul class="text-sm space-y-2">
                    <li><strong>{{ __('contact.email') }}:</strong> support@myshop.com</li>
                    <li><strong>{{ __('contact.phone') }}:</strong> +91‑9135164485</li>
                    <li><strong>{{ __('contact.location') }}:</strong> Chandigarh, India</li>
                </ul>
            </div>

            <div class="p-10">
                @if(session('success'))
                    <div class="mb-4 text-green-600 font-semibold text-center">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 text-red-600 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ url(app()->getLocale() . '/contact') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="name" class="block mb-1 font-medium">{{ __('contact.name') }}</label>
                        <input id="name" name="name" required
                               class="w-full px-4 py-2 border rounded dark:bg-gray-800 dark:border-gray-700"
                               value="{{ old('name') }}">
                    </div>
                    <div>
                        <label for="email" class="block mb-1 font-medium">{{ __('contact.email') }}</label>
                        <input id="email" name="email" type="email" required
                               class="w-full px-4 py-2 border rounded dark:bg-gray-800 dark:border-gray-700"
                               value="{{ old('email') }}">
                    </div>
                    <div>
                        <label for="message" class="block mb-1 font-medium">{{ __('contact.message') }}</label>
                        <textarea id="message" name="message" rows="5" required
                                  class="w-full px-4 py-2 border rounded dark:bg-gray-800 dark:border-gray-700">{{ old('message') }}</textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow">
                            {{ __('contact.send') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="mt-12 text-center text-sm text-gray-500 dark:text-gray-400 pb-6">
        &copy; {{ date('Y') }} MyShop. {{ __('contact.rights') }}
    </footer>

    <script>
        function toggleDark() {
            document.documentElement.classList.toggle('dark');
        }
    </script>
</body>
</html>
