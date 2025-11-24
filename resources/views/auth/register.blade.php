@extends('layouts.app')

@section('content')

<div class="flex justify-center items-center h-[85vh] animate-fade-in">
    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">Daftar Akaun Pelajar</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-semibold text-gray-700">Nama Penuh</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-400">
            </div>

            <div class="mb-4">
                <label for="ndp" class="block text-sm font-semibold text-gray-700">Nombor Daftar Pelajar (NDP)</label>
                <input id="ndp" type="text" name="ndp" value="{{ old('ndp') }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-400">
            </div>

            <div class="mb-4">
                <label for="semester" class="block text-sm font-semibold text-gray-700">Semester</label>
                <select id="semester" name="semester" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-400">
                    <option value="">-- Pilih Semester --</option>
                    <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>Semester 1</option>
                    <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>Semester 2</option>
                    <option value="3" {{ old('semester') == '3' ? 'selected' : '' }}>Semester 3</option>
                    <option value="4" {{ old('semester') == '4' ? 'selected' : '' }}>Semester 4</option>
                    <option value="5" {{ old('semester') == '5' ? 'selected' : '' }}>Semester 5</option>
                    <option value="6" {{ old('semester') == '6' ? 'selected' : '' }}>Semester 6</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="email" class="block text-sm font-semibold text-gray-700">ID Pengguna</label>
                <input id="email" type="text" name="email" value="{{ old('email') }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-400">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-semibold text-gray-700">Kata Laluan</label>
                <input id="password" type="password" name="password" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-400">
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">Sahkan Kata Laluan</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-400">
            </div>

            <button type="submit"
                class="bg-green-600 hover:bg-green-700 w-full py-2 text-white font-semibold rounded-lg transition">
                Daftar Akaun
            </button>

            <div class="text-center mt-4">
                <p class="text-gray-600 text-sm">Sudah ada akaun?
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-semibold">
                        Log Masuk
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
