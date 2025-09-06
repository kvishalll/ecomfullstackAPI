<div class="sidebar">
        <div class="logo_content">
            <div class="logo">
                <i class="#"></i>
                <div class="logo_name">Music Sphere</div>
            </div>
        </div>
        <i class="bx bx-menu" id="btn"></i>
        <ul class="nav_list">
            <li>
                <i class="bx bx-search"></i>
                <input type="text" placeholder="Search..." x-model="searchQuery">
                <span class="tooltip">Search</span>
            </li>
            <li>
                <a href="{{ route('user.music.index') }}">
                    <i class="bx bx-grid-alt"></i>
                    <span class="links_name">Home</span>
                </a>
                <span class="tooltip">Home</span>
            </li>
            <li>
                <a href="{{ route('user.music.playlist') }}">
                    <i class="bx bx-folder"></i>
                    <span class="links_name">Playlist</span>
                </a>
                <span class="tooltip">Playlist</span>
            </li>
            <li>
                <a href="{{ route('user.products') }}">
                    <i class="bx bx-cart-alt"></i>
                    <span class="links_name">Products</span>
                </a>
                <span class="tooltip">Products</span>
            </li>
            <li>
                <a href="{{ route('user.music.saved') }}">
                <i class="bx bx-heart"></i>
                <span class="links_name">Saved</span>
                </a>
                <span class="tooltip">Saved</span>
            </li>
            <li>
                <a href="#">
                    <i class="bx bx-user"></i>
                    <span class="links_name">
                        @auth
                           {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                        @endauth
                    </span>
                </a>
                <span class="tooltip">User</span>
            </li>
            <li>
                <a href="{{ route('user.logout') }}">
                <i class="bx bx-log-out"></i>
                <span class="links_name">Logout</span>
                </a>
                <span class="tooltip">Logout</span>
            </li>
        </ul>
</div>