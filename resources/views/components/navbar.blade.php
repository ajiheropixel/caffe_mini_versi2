@php
    $user = Auth::user();
    $role = $user->role ?? 'guest';
@endphp

<nav class="bg-gradient-to-r from-amber-800 to-amber-700 text-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-3 flex-wrap gap-4">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="text-xl font-bold flex items-center gap-2 hover:opacity-90 transition">
                <span class="text-2xl">☕</span>
                <span class="tracking-wide">CaffeMini</span>
                @if ($role != 'guest')
                    <span class="text-xs bg-amber-100 text-amber-800 px-2 py-1 rounded-full ml-2 font-semibold">
                        {{ ucfirst($role) }}
                    </span>
                @endif
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-2">
                <a href="{{ url('/') }}"
                    class="px-4 py-2 rounded-lg hover:bg-amber-600 hover:text-white transition duration-300">
                    🏠 Home
                </a>

                @auth
                    <a href="{{ route('orders.history') }}"
                        class="px-4 py-2 rounded-lg hover:bg-amber-600 hover:text-white transition duration-300">
                        📋 Riwayat
                    </a>
                @endauth

                @auth
                    @if ($role == 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                            class="px-4 py-2 rounded-lg bg-amber-100 text-amber-800 font-semibold hover:bg-amber-200 transition">
                            🔧 Admin Panel
                        </a>
                    @endif
                    @if ($role == 'owner')
                        <a href="{{ route('owner.dashboard') }}"
                            class="px-4 py-2 rounded-lg bg-amber-100 text-amber-800 font-semibold hover:bg-amber-200 transition">
                            📊 Owner Panel
                        </a>
                    @endif
                    @if ($role == 'kasir')
                        <a href="{{ route('kasir.orders') }}"
                            class="px-4 py-2 rounded-lg bg-amber-100 text-amber-800 font-semibold hover:bg-amber-200 transition">
                            🧾 Kasir Panel
                        </a>
                    @endif
                @endauth

                @auth
                    <form action="{{ route('logout') }}" method="POST" class="inline-block ml-2">
                        @csrf
                        <button type="submit"
                            class="px-5 py-2 rounded-lg bg-rose-700 text-white font-semibold hover:bg-rose-800 transition duration-300 flex items-center gap-2 shadow-md">
                            <span class="text-lg">🚪</span>
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 transition">🔑 Login</a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 transition">📝
                        Register</a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn"
                class="md:hidden text-white focus:outline-none p-2 hover:bg-amber-600 rounded-lg transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4 border-t border-amber-600 mt-2 pt-4">
            <div class="flex flex-col space-y-2">
                <a href="{{ url('/') }}" class="px-4 py-3 rounded-lg hover:bg-amber-600 transition">🏠 Home</a>
                @auth
                    <a href="{{ route('orders.history') }}" class="px-4 py-3 rounded-lg hover:bg-amber-600 transition">📋
                        Riwayat</a>
                @endauth
                @auth
                    @if ($role == 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                            class="px-4 py-3 rounded-lg hover:bg-amber-600 transition">🔧 Admin Panel</a>
                    @endif
                    @if ($role == 'owner')
                        <a href="{{ route('owner.dashboard') }}"
                            class="px-4 py-3 rounded-lg hover:bg-amber-600 transition">📊 Owner Panel</a>
                    @endif
                    @if ($role == 'kasir')
                        <a href="{{ route('kasir.orders') }}" class="px-4 py-3 rounded-lg hover:bg-amber-600 transition">🧾
                            Kasir Panel</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-3 rounded-lg bg-rose-700 text-white hover:bg-rose-800 transition flex items-center gap-2 justify-center">
                            <span>🚪</span> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-3 rounded-lg hover:bg-amber-600 transition">🔑 Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-3 rounded-lg hover:bg-amber-600 transition">📝
                        Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
    const mobileBtn = document.getElementById('mobile-menu-btn');
    if (mobileBtn) {
        mobileBtn.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    }
</script>
