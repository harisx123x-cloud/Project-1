@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center h-[75vh] animate-fade-in">
    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">Log Masuk</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label for="email" class="block text-sm font-semibold text-gray-700">ID Pengguna</label>
                <input id="email" type="text" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-400">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-semibold text-gray-700">Kata Laluan</label>
                <input id="password" type="password" name="password" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-400">
            </div>

            <div class="flex justify-between items-center mb-4">
                <label class="flex items-center text-sm">
                    <input type="checkbox" name="remember" class="mr-1"> Ingat Saya
                </label>
            </div>

            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 w-full py-2 text-white font-semibold rounded-lg transition">
                Log Masuk
            </button>

            <div class="text-center mt-4">
                <p class="text-gray-600 text-sm">Belum ada akaun? 
                    <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-semibold">
                        Daftar Sekarang
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
