<nav class="sticky top-0 z-50 bg-white/30 backdrop-blur-md border-b border-white/20 shadow-lg w-full">
    <div class="container mx-auto px-2 py-2 flex items-center justify-between">
        <!-- Logo Ikon Kunyit (kiri) -->
        <a href="{{ route('home') }}" class="text-3xl text-teal-800 hover:text-teal-600 transition" aria-label="Beranda">
            <i class="fas fa-seedling"></i>
        </a>

        <!-- Desktop Menu (kanan) -->
        <div class="hidden md:flex items-center space-x-2">
            <a href="{{ route('home') }}#hero" 
               class="text-gray-800 hover:text-teal-600 transition font-medium whitespace-nowrap {{ request()->routeIs('home') ? 'text-teal-600 font-semibold' : '' }}">
               Beranda
            </a>
            <a href="{{ route('about') }}" 
               class="text-gray-800 hover:text-teal-600 transition font-medium whitespace-nowrap {{ request()->routeIs('about') ? 'text-teal-600 font-semibold' : '' }}">
               Tentang
            </a>
            <a href="{{ route('products') }}" 
               class="text-gray-800 hover:text-teal-600 transition font-medium whitespace-nowrap {{ request()->routeIs('products') ? 'text-teal-600 font-semibold' : '' }}">
               Produk
            </a>
            <a href="{{ route('testimonials') }}" 
               class="text-gray-800 hover:text-teal-600 transition font-medium whitespace-nowrap {{ request()->routeIs('testimonials') ? 'text-teal-600 font-semibold' : '' }}">
               Testimoni
            </a>
            <a href="{{ route('login') }}" 
               class="text-gray-800 hover:text-teal-600 transition font-medium whitespace-nowrap {{ request()->routeIs('login') ? 'text-teal-600 font-semibold' : '' }}">
               Login
            </a>
        </div>

        <!-- Mobile Menu Button -->
        <button class="md:hidden text-gray-800 focus:outline-none" onclick="toggleMobileMenu()">
            <i class="fas fa-bars text-2xl"></i>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white/80 backdrop-blur-md border-t border-white/20 w-full">
        <div class="container mx-auto px-3 py-2">
            <a href="{{ route('home') }}#hero" class="block py-2 text-gray-800 hover:text-teal-600 transition {{ request()->routeIs('home') ? 'text-teal-600 font-semibold' : '' }}">Beranda</a>
            <a href="{{ route('about') }}" class="block py-2 text-gray-800 hover:text-teal-600 transition {{ request()->routeIs('about') ? 'text-teal-600 font-semibold' : '' }}">Tentang</a>
            <a href="{{ route('products') }}" class="block py-2 text-gray-800 hover:text-teal-600 transition {{ request()->routeIs('products') ? 'text-teal-600 font-semibold' : '' }}">Produk</a>
            <a href="{{ route('testimonials') }}" class="block py-2 text-gray-800 hover:text-teal-600 transition {{ request()->routeIs('testimonials') ? 'text-teal-600 font-semibold' : '' }}">Testimoni</a>
            <a href="{{ route('login') }}" class="block py-2 text-gray-800 hover:text-teal-600 transition {{ request()->routeIs('login') ? 'text-teal-600 font-semibold' : '' }}">Login</a>
        </div>
    </div>
</nav>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    }
</script>