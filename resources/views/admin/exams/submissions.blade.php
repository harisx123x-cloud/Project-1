<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📊 Penyerahan Peperiksaan - {{ $exam->title }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Exam Info -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $exam->title }}</h3>
                        @if($exam->description)
                            <p class="text-gray-600 mb-3">{{ $exam->description }}</p>
                        @endif
                        <div class="flex gap-4 text-sm text-gray-600">
                            <div>
                                <span class="font-semibold">Jumlah Soalan:</span>
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded ml-1">{{ $exam->questions_count }}</span>
                            </div>
                            <div>
                                <span class="font-semibold">Jumlah Penyerahan:</span>
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded ml-1">{{ $submissions->count() }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.exams.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Submissions List -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Senarai Pelajar</h3>

                    <div class="flex items-center gap-3">
                        <!-- Download PDF Button -->
                        <a href="{{ route('admin.exams.downloadMarks', $exam->id) }}" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded" target="_blank" rel="noopener">
                            📥 Muat Turun Markah (PDF)
                        </a>

                        <!-- Release All Button -->
                        <form method="POST" action="{{ route('admin.exams.releaseAllMarks', $exam->id) }}" onsubmit="return confirm('Adakah anda pasti ingin mengeluarkan markah kepada semua pelajar yang telah dinilai sepenuhnya?');">
                            @csrf
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                                📢 Keluarkan Semua Markah
                            </button>
                        </form>
                    </div>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left border">#</th>
                                <th class="px-4 py-2 text-left border">Nama Pelajar</th>
                                <th class="px-4 py-2 text-left border">NDP</th>
                                <th class="px-4 py-2 text-left border">ID Pengguna</th>
                                <th class="px-4 py-2 text-left border">Masa Hantar</th>
                                <th class="px-4 py-2 text-center border">Status Penilaian</th>
                                <th class="px-4 py-2 text-center border">Status Keluaran</th>
                                <th class="px-4 py-2 text-center border">Markah</th>
                                <th class="px-4 py-2 text-center border">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($submissions as $index => $submission)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                                    <td class="px-4 py-2 border font-semibold">{{ $submission->user->name }}</td>
                                    <td class="px-4 py-2 border text-sm text-gray-600">{{ $submission->user->ndp ?? '-' }}</td>
                                    <td class="px-4 py-2 border text-sm text-gray-600">{{ $submission->user->email }}</td>
                                    <td class="px-4 py-2 border text-sm">
                                        {{ $submission->submitted_at->format('d/m/Y h:i A') }}
                                    </td>
                                    <td class="px-4 py-2 border text-center">
                                        @if($submission->is_fully_graded)
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                ✅ Selesai
                                            </span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                ⏳ Belum Selesai ({{ $submission->graded_answers }}/{{ $submission->total_answers }})
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border text-center">
                                        @if($submission->is_released)
                                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                ✓ Dikeluarkan
                                            </span>
                                            <p class="text-xs text-gray-500 mt-1">{{ $submission->released_at->format('d/m/Y h:i A') }}</p>
                                        @else
                                            <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                🔒 Belum Dikeluarkan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border text-center">
                                        @if($submission->total_score !== null)
                                            <span class="text-lg font-bold text-blue-600">{{ $submission->total_score }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.exams.review', [$exam->id, $submission->user_id]) }}"
                                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                                Semak
                                            </a>

                                            @if($submission->is_fully_graded && !$submission->is_released)
                                                <form method="POST" action="{{ route('admin.exams.releaseMarks', [$exam->id, $submission->user_id]) }}" onsubmit="return confirm('Adakah anda pasti ingin mengeluarkan markah kepada pelajar ini?');">
                                                    @csrf
                                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                                        Keluarkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-8 text-gray-500">
                                        Tiada penyerahan lagi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
