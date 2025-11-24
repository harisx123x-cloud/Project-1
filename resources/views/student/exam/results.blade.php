<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📊 Keputusan Peperiksaan</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Success/Error Messages -->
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

            <!-- Results List -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Keputusan Yang Telah Dikeluarkan</h3>

                @if($submissions->count() > 0)
                    <div class="space-y-4">
                        @foreach($submissions as $submission)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h4 class="text-xl font-bold text-gray-800 mb-2">
                                            {{ $submission->exam->title }}
                                        </h4>

                                        @if($submission->exam->description)
                                            <p class="text-gray-600 text-sm mb-3">{{ $submission->exam->description }}</p>
                                        @endif

                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                                            <div>
                                                <span class="text-gray-600">Tarikh Hantar:</span>
                                                <p class="font-semibold">{{ $submission->submitted_at->format('d/m/Y') }}</p>
                                                <p class="text-xs text-gray-500">{{ $submission->submitted_at->format('h:i A') }}</p>
                                            </div>
                                            <div>
                                                <span class="text-gray-600">Tarikh Keluaran:</span>
                                                <p class="font-semibold">{{ $submission->released_at->format('d/m/Y') }}</p>
                                                <p class="text-xs text-gray-500">{{ $submission->released_at->format('h:i A') }}</p>
                                            </div>
                                            <div>
                                                <span class="text-gray-600">Markah:</span>
                                                <p class="text-2xl font-bold text-blue-600">{{ $submission->total_score }}</p>
                                            </div>
                                            <div>
                                                <span class="text-gray-600">Status:</span>
                                                <p>
                                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                        ✓ Dikeluarkan
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ml-4">
                                        <a href="{{ route('student.exam.resultDetail', $submission->exam->id) }}"
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded inline-block">
                                            Lihat Butiran
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="text-6xl mb-4">📋</div>
                        <p class="text-gray-500 text-lg mb-2">Tiada keputusan dikeluarkan lagi</p>
                        <p class="text-gray-400 text-sm">Keputusan peperiksaan anda akan dipaparkan di sini setelah guru mengeluarkannya.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
