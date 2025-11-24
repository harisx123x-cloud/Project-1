<nav x-data="{ open: false }" class="bg-blue-600 shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-white hover:text-blue-100">
                    SPTO
                </a>

                <div class="hidden space-x-8 sm:flex sm:ml-10">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')" class="text-blue-100 hover:text-white hover:border-white">
                        {{ __('Halaman utama') }}
                    </x-nav-link>

                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')" class="text-blue-100 hover:text-white hover:border-white">
                        {{ __('Tentang sistem') }}
                    </x-nav-link>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-blue-100 hover:text-white hover:border-white">
                                {{ __('Dashboard Admin') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.allowed_emails')" :active="request()->routeIs('admin.allowed_emails')" class="text-blue-100 hover:text-white hover:border-white">
                                {{ __('Senarai Pelajar') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.assignments')" :active="request()->routeIs('admin.assignments')" class="text-blue-100 hover:text-white hover:border-white">
                                {{ __('Senarai Tugasan') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.exams.index')" :active="request()->routeIs('admin.exams.index')">
                                {{ __('Peperiksaan') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.user.index')">
                                {{ __('Senarai Pengguna') }}
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('student.dashboard')" :active="request()->routeIs('student.dashboard')" class="text-blue-100 hover:text-white hover:border-white">
                                {{ __('Dashboard Pelajar') }}
                            </x-nav-link>
                            <x-nav-link :href="route('student.assignment')" :active="request()->routeIs('student.assignment')" class="text-blue-100 hover:text-white hover:border-white">
                                {{ __('Tugasan') }}
                            </x-nav-link>
                            <x-nav-link :href="route('student.exam.index')" :active="request()->routeIs('student.exam.*')" class="text-blue-100 hover:text-white hover:border-white">
                                {{ __('Peperiksaan') }}
                            </x-nav-link>
                            <x-nav-link :href="route('student.exam.results')" :active="request()->routeIs('student.exam.results*')" class="text-blue-100 hover:text-white hover:border-white">
                                {{ __('Keputusan') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right side -->
            <div class="flex items-center space-x-4">
                @auth
                    <div class="relative">
                        <button id="userMenu"
                            class="flex items-center bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">
                            {{ Auth::user()->name }}
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div id="userDropdown"
                            class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border">
                            <a href="{{ route('profile.edit') }}"
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">
                                    Log Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-blue-100 hover:text-white font-medium">Log Masuk</a>
                    <a href="{{ route('register') }}" class="text-blue-100 hover:text-white font-medium">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
// Attach event listeners to make the user dropdown more reliable.
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('userMenu');
    const dropdown = document.getElementById('userDropdown');

    if (!btn || !dropdown) return;

    // Toggle when clicking the button
    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.classList.toggle('hidden');
    });

    // Close when clicking outside
    document.addEventListener('click', function (e) {
        if (!dropdown.classList.contains('hidden') && !dropdown.contains(e.target) && !btn.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            dropdown.classList.add('hidden');
        }
    });
});
</script>
