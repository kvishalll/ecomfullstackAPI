<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Admin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
</head>
<body id="page-top" class="bg-gray-100 font-sans">
    <div id="wrapper" class="flex">
        <div class="bg-indigo-700 text-white w-64 min-h-screen flex flex-col">
            <a class="flex items-center justify-center h-16 bg-indigo-800 text-white text-xl font-bold" href="{{ url('/admin/dashboard') }}">
                <div class="transform -rotate-15 mr-2">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                SB Admin <sup class="text-xs">2</sup>
            </a>
            <hr class="border-t border-indigo-600 my-0">
            <ul class="flex-grow">
                <li class="nav-item">
                    <a class="block py-3 px-6 text-indigo-100 hover:bg-indigo-600 transition-colors duration-200" href="{{ url('/admin/dashboard') }}">
                        <i class="fas fa-fw fa-tachometer-alt mr-2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <hr class="border-t border-indigo-600 my-2">
                <div class="text-xs uppercase text-indigo-300 px-6 mb-2">Addons</div>
                <li class="nav-item relative">
                    <button type="button"
                        class="w-full text-left py-3 px-6 text-indigo-100 hover:bg-indigo-600 transition-colors duration-200 flex justify-between items-center focus:outline-none"
                        onclick="toggleDropdown('products-collapse')">
                        <span class="flex items-center">
                            <i class="fas fa-fw fa-shopping-cart mr-2"></i>
                            <span>Products</span>
                        </span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    <div id="products-collapse" class="hidden bg-indigo-600 py-2 relative left-0 w-full z-20">
                        <a class="block py-2 px-8 text-indigo-100 hover:bg-indigo-500 transition-colors duration-200" href="{{ url('/admin/add-to-product') }}">Add to Product</a>
                        <a class="block py-2 px-8 text-indigo-100 hover:bg-indigo-500 transition-colors duration-200" href="{{ url('/admin/view-product') }}">View Product</a>
                        <a class="block py-2 px-8 text-indigo-100 hover:bg-indigo-500 transition-colors duration-200" href="{{ url('/admin/view-orders') }}">View Orders</a>
                    </div>
                </li>

                <li class="nav-item relative">
                    <a class="block py-3 px-6 text-indigo-100 hover:bg-indigo-600 transition-colors duration-200" href="{{ route('uploads.index') }}">
                        <i class="fas fa-music mr-2"></i>
                        <span>Music Uploads</span>
                    </a>
                </li>

            </ul>
            <div class="text-center p-4 hidden md:block">
                <button class="rounded-full border-0 bg-indigo-500 text-white w-8 h-8 flex items-center justify-center hover:bg-indigo-400 focus:outline-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <div id="content-wrapper" class="flex-grow flex flex-col">
            <nav class="bg-white shadow-md mb-4 py-4 px-6 flex items-center justify-between">
                <button id="sidebarToggleTop" class="text-gray-500 md:hidden focus:outline-none">
                    <i class="fa fa-bars text-lg"></i>
                </button>
                <form class="hidden sm:inline-block relative w-1/2 max-w-md">
                    <input type="text" class="form-input py-2 px-4 pl-10 block w-full border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-300" placeholder="Search for..." aria-label="Search">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <button class="text-gray-400" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                <ul class="flex items-center space-x-4">
                    <li class="relative">
                        <a class="flex items-center text-gray-600 hover:text-gray-800" href="#" id="userDropdown" role="button"
                            onclick="event.preventDefault(); document.getElementById('user-dropdown-menu').classList.toggle('hidden');">
                            <span class="mr-2 hidden lg:inline text-sm">{{ Auth::user()->first_name ?? 'Admin' }}</span>
                            <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('img/admin_profile.jfif') }}" alt="Profile">
                        </a>
                        <div id="user-dropdown-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" href="#">Profile</a>
                            <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" href="#">Settings</a>
                            <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" href="#">Activity Log</a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" href="#" onclick="event.preventDefault(); document.getElementById('logoutModal').classList.remove('hidden');">Logout</a>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="flex-grow">
                @yield('content')
            </div>

            <footer class="bg-white shadow-md py-4 mt-6">
                <div class="container mx-auto px-4 text-center text-gray-600">
                    <span>&copy; Your Website 2025</span>
                </div>
            </footer>
        </div>
    </div>

    <div id="logoutModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-sm relative">
            <div class="p-6">
                <h5 class="text-xl font-semibold mb-4">Ready to Leave?</h5>
                <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 focus:outline-none" onclick="document.getElementById('logoutModal').classList.add('hidden');">&times;</button>
                <div class="text-gray-700 mb-6">Select "Logout" below if you are ready to end your current session.</div>
                <div class="flex justify-end space-x-3">
                    <button class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 focus:outline-none" onclick="document.getElementById('logoutModal').classList.add('hidden');">Cancel</button>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="inline">@csrf
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown(id) {
            document.getElementById(id).classList.toggle('hidden');
        }
        window.addEventListener('click', function(e) {
            const userDropdown = document.getElementById('userDropdown');
            const userDropdownMenu = document.getElementById('user-dropdown-menu');
            if (userDropdown && !userDropdown.contains(e.target) && !userDropdownMenu.contains(e.target)) {
                userDropdownMenu.classList.add('hidden');
            }
        });
        document.getElementById('user-dropdown-menu').addEventListener('click', function(e) {
            e.stopPropagation();
        });
    </script>
</body>
</html>