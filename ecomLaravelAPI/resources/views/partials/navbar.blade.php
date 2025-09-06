    <nav class="sticky top-0 z-50 bg-gradient-to-r from-blue-600 to-blue-500 shadow-lg rounded-b-2xl">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <a href="{{ route('user.products') }}" class="font-extrabold text-white text-2xl tracking-wide">MyShop</a>
                </div>
                <!-- Desktop Links -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('user.profile') }}" class="text-white hover:text-yellow-300 font-medium transition">Profile</a>
                    <a href="{{ route('user.cart') }}" class="block py-2 text-white hover:text-yellow-300 font-medium">Cart</a>
                    <a href="{{ route('user.checkout') }}" class="text-white hover:text-yellow-300 font-medium transition">Checkout</a>
                    <a href="{{ route('user.orders') }}" class="text-white hover:text-yellow-300 font-medium transition">My Orders</a>
                    <a href="{{ route('user.music.index') }}" class="text-white hover:text-yellow-300 font-medium transition">Music</a>
                    <a href="{{ route('user.logout') }}" class="block py-2 text-white hover:text-yellow-300 font-medium">Logout</a>
                </div>
                <!-- Mobile Button -->
                <div class="md:hidden flex items-center">
                    <button id="nav-toggle" class="text-fwhite focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="nav-menu" class="hidden md:hidden px-4 pb-4">
            <a href="{{ route('user.profile') }}" class="block py-2 text-white hover:text-yellow-300 font-medium">Profile</a>
            <a href="{{ route('user.cart') }}" class="block py-2 text-white hover:text-yellow-300 font-medium">Cart</a>
            <a href="{{ route('user.checkout') }}" class="block py-2 text-white hover:text-yellow-300 font-medium">Checkout</a>
            <a href="{{ route('user.orders') }}" class="block py-2 text-white hover:text-yellow-300 font-medium">My Orders</a>
            <a href="{{ route('user.music.index') }}" class="text-white hover:text-yellow-300 font-medium transition">Music</a>
            <a href="{{ route('user.logout') }}" class="block py-2 text-white hover:text-yellow-300 font-medium">Logout</a>
        </div>
    </nav>