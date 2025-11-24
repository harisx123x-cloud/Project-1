<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">➕ Tambah Pengguna Baru</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <!-- Role -->
                    <div class="mb-4">
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Peranan</label>
                        <select name="role" id="role" required
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('role') border-red-500 @enderror">
                            <option value="">Pilih Peranan</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                        </select>
                        @error('role')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                            required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div id="student-fields" style="display: {{ old('role') === 'student' ? 'block' : 'none' }};">
                        <!-- NDP -->
                        <div class="mb-4">
                            <label for="ndp" class="block text-sm font-medium text-gray-700 mb-2">Nombor Daftar Pelajar (NDP)</label>
                            <input type="text" name="ndp" id="ndp" value="{{ old('ndp') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('ndp') border-red-500 @enderror">
                            @error('ndp')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Semester -->
                        <div class="mb-4">
                            <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                            <select id="semester" name="semester"
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('semester') border-red-500 @enderror">
                                <option value="">-- Pilih Semester --</option>
                                <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>Semester 1</option>
                                <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>Semester 2</option>
                                <option value="3" {{ old('semester') == '3' ? 'selected' : '' }}>Semester 3</option>
                                <option value="4" {{ old('semester') == '4' ? 'selected' : '' }}>Semester 4</option>
                                <option value="5" {{ old('semester') == '5' ? 'selected' : '' }}>Semester 5</option>
                                <option value="6" {{ old('semester') == '6' ? 'selected' : '' }}>Semester 6</option>
                            </select>
                            @error('semester')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Email / ID Pengguna -->
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">ID Pengguna (Emel)</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                            required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Kata Laluan</label>
                        <input type="password" name="password" id="password"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                            required>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Confirmation -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Pengesahan Kata Laluan</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Batal
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Simpan
                        </button>
                    </div>
                </form>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const roleSelect = document.getElementById('role');
                        const studentFields = document.getElementById('student-fields');

                        function toggleStudentFields() {
                            if (!roleSelect) return;
                            if (roleSelect.value === 'student') {
                                studentFields.style.display = 'block';
                                // make required
                                document.getElementById('ndp').required = true;
                                document.getElementById('semester').required = true;
                            } else {
                                studentFields.style.display = 'none';
                                if (document.getElementById('ndp')) document.getElementById('ndp').required = false;
                                if (document.getElementById('semester')) document.getElementById('semester').required = false;
                            }
                        }

                        if (roleSelect) {
                            roleSelect.addEventListener('change', toggleStudentFields);
                            toggleStudentFields();
                        }
                    });
                </script>
            </div>
        </div>
    </div>
</x-app-layout>
