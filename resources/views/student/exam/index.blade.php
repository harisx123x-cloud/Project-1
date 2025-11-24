<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📝 Senarai Peperiksaan</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4">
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

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-6">Peperiksaan Yang Tersedia</h3>

                @forelse($exams as $exam)
                    <div class="border border-gray-200 rounded-lg p-6 mb-4 hover:shadow-md transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="text-xl font-bold text-gray-800 mb-2">{{ $exam->title }}</h4>
                                <p class="text-gray-600 mb-3">{{ $exam->description ?: 'Tiada penerangan.' }}</p>

                                <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <span class="font-semibold mr-2">📊 Bilangan Soalan:</span>
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $exam->questions_count }}</span>
                                    </div>

                                    @if($exam->start_time)
                                        <div class="flex items-center">
                                            <span class="font-semibold mr-2">🕐 Masa Mula:</span>
                                            <span>{{ \Carbon\Carbon::parse($exam->start_time)->format('d/m/Y h:i A') }}</span>
                                        </div>
                                    @endif

                                    @if($exam->end_time)
                                        <div class="flex items-center">
                                            <span class="font-semibold mr-2">🕐 Masa Tamat:</span>
                                            <span>{{ \Carbon\Carbon::parse($exam->end_time)->format('d/m/Y h:i A') }}</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Status Badge -->
                                <div class="mt-4">
                                    @if($exam->status === 'upcoming')
                                        <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            ⏰ Belum Bermula
                                        </span>
                                        @if($exam->start_time)
                                            <p class="text-sm text-gray-500 mt-2">
                                                Peperiksaan akan bermula pada {{ \Carbon\Carbon::parse($exam->start_time)->format('d/m/Y h:i A') }}
                                            </p>
                                        @endif
                                    @elseif($exam->status === 'ended')
                                        <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            ⛔ Telah Tamat
                                        </span>
                                        @if($exam->end_time)
                                            <p class="text-sm text-gray-500 mt-2">
                                                Peperiksaan telah tamat pada {{ \Carbon\Carbon::parse($exam->end_time)->format('d/m/Y h:i A') }}
                                            </p>
                                        @endif
                                    @else
                                        <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            ✅ Sedang Aktif
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="ml-4">
                                @if($exam->start_time->isPast() && $exam->end_time->isFuture())
                                    <a href="{{ route('student.exam.show', $exam->id) }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold inline-block">
                                        Mula Peperiksaan
                                    </a>
                                @else
                                    <button disabled
                                            class="bg-gray-400 text-white px-6 py-3 rounded-lg font-semibold cursor-not-allowed inline-block">
                                        Tidak Tersedia
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-gray-500 text-lg">Tiada peperiksaan tersedia pada masa ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
