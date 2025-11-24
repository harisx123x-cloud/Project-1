<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Sistem Peperiksaan dan Tugasan Online') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased bg-gray-50 text-gray-800">
        <!-- Navigation -->
        @include('layouts.navigation')

        <!-- Main Content -->
        <main class="min-h-screen">
            {{-- Support Blade component slot (for component-based pages) --}}
            @isset($slot)
                {{ $slot }}
            @endisset

            {{-- Support traditional section/content (for views that use @extends + @section) --}}
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="text-center py-4 bg-blue-600 text-white mt-10">
            <p>© {{ date('Y') }} Sistem Peperiksaan dan Tugasan Online</p>
        </footer>
        {{-- SweetAlert2 CDN for nice notifications --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        {{-- Toast from session or request (type,title,text) --}}
        @php
            $toast = session('toast');
            if (!$toast && request()->has('toast')) {
                // map known request toast keys
                $key = request()->get('toast');
                if ($key === 'logged_out') {
                    $toast = ['type' => 'success', 'title' => 'Log Keluar', 'text' => 'Anda telah berjaya log keluar.', 'toast' => true, 'position' => 'top-end'];
                }
            }
            // If there are validation errors and no toast set, show the first error as a toast
            if (!$toast && $errors->any()) {
                $first = $errors->first();
                $toast = ['type' => 'error', 'title' => 'Ralat', 'text' => $first, 'toast' => true, 'position' => 'top-end'];
            }
        @endphp

        @if($toast)
            <script>
                (function(){
                    const t = @json($toast);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: t.type || 'info',
                            title: t.title || '',
                            text: t.text || '',
                            timer: t.timer || 2500,
                            showConfirmButton: t.showConfirmButton === true || false,
                            toast: t.toast === true || false,
                            position: t.position || 'top-end'
                        });
                    } else {
                        // fallback
                        alert((t.title ? t.title + " - " : "") + (t.text || ''));
                    }
                })();
            </script>
        @endif
    </body>
</html>
