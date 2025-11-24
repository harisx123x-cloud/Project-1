@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center h-[80vh] animate-fade-in">
    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">Set Semula Kata Laluan</h2>

        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
@php
            <!-- Token (dari pautan email) -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
@endphp
            <div class="mb-4">
                <label for="email" class="block text-sm font-semibold text-gray-700">Alamat Emel</label>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 focus:outline-none focus:ring focus:ring-blue-400">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-semibold text-gray-700">Kata Laluan Baharu</label>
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
                Set Semula Kata Laluan
            </button>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-blue-600 transition">
                    ← Kembali ke Halaman Log Masuk
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
