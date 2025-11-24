<x-app-layout>
    <!-- Background wrapper: uses public/images/task.jpg (or change filename if needed) -->
    <div class="min-h-screen bg-cover bg-center" style="background-image: url('{{ asset('images/task.webp') }}');">
        <!-- Semi-opaque overlay for legibility -->
        <div class="min-h-screen bg-black bg-opacity-40">
            <div class="text-center py-12">
                <h1 class="text-3xl font-bold text-white mb-6">Selamat Datang ke Sistem Peperiksaan & Tugasan Online</h1>
                <p class="text-gray-200 mb-10">Platform rasmi untuk pelajar dan pensyarah mengurus peperiksaan serta tugasan secara digital.</p>

                @guest
                    <div class="flex justify-center gap-8">
                        <!-- Pelajar -->
                        <div class="bg-white/90 shadow-md rounded-xl p-6 w-80 hover:shadow-lg transition">
                            <h2 class="text-lg font-semibold mb-2">Untuk Pelajar</h2>
                            <p class="text-gray-600 mb-4">Daftar untuk akses tugasan dan peperiksaan anda.</p>
                            <a href="{{ route('register') }}" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                                Daftar Sekarang
                            </a>
                        </div>

                        <!-- Admin -->
                        <div class="bg-white/90 shadow-md rounded-xl p-6 w-80 hover:shadow-lg transition">
                            <h2 class="text-lg font-semibold mb-2">Untuk Admin</h2>
                            <p class="text-gray-600 mb-4">Log masuk untuk mengurus pelajar dan peperiksaan.</p>
                            <a href="{{ route('login') }}" class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">
                                Login Admin
                            </a>
                        </div>
                    </div>
                @else
                    <div class="mt-8">
                        <p class="text-lg text-white">
                            Anda telah log masuk sebagai <strong>{{ Auth::user()->role }}</strong>.
                        </p>
                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('student.dashboard') }}"
                           class="mt-5 inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                           Pergi ke Dashboard
                        </a>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</x-app-layout>
