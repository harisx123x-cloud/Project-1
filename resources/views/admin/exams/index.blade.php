<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📚 Pengurusan Peperiksaan</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">Senarai Peperiksaan</h3>
                    <a href="{{ route('admin.exams.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                        + Tambah Peperiksaan
                    </a>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-blue-50">
                            <tr>
                                <th class="px-4 py-2 text-left border">#</th>
                                <th class="px-4 py-2 text-left border">Nama Peperiksaan</th>
                                <th class="px-4 py-2 text-left border">Penerangan</th>
                                <th class="px-4 py-2 text-center border">Bil. Soalan</th>
                                <th class="px-4 py-2 text-center border">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($exams as $index => $exam)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                                <td class="px-4 py-2 border font-semibold">{{ $exam->title }}</td>
                                <td class="px-4 py-2 border text-sm text-gray-600">
                                    {{ Str::limit($exam->description, 50) ?: '-' }}
                                </td>
                                <td class="px-4 py-2 border text-center">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm font-semibold">
                                        {{ $exam->questions_count }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 border text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.exams.addQuestion', $exam->id) }}"
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                            ➕ Soalan
                                        </a>
                                        <a href="{{ route('admin.exams.submissions', $exam->id) }}"
                                           class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                            📊 Penyerahan
                                        </a>
                                        <form method="POST" action="{{ route('admin.exams.destroy', $exam->id) }}" class="inline" onsubmit="return confirm('Adakah anda pasti mahu memadam peperiksaan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                                🗑️ Padam
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center p-4 text-gray-500">Tiada peperiksaan lagi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
