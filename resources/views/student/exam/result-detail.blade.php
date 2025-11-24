<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📊 Butiran Keputusan - {{ $exam->title }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Exam Summary -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $exam->title }}</h3>
                        @if($exam->description)
                            <p class="text-gray-600 mb-3">{{ $exam->description }}</p>
                        @endif

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                            <div class="bg-blue-50 p-3 rounded">
                                <p class="text-sm text-gray-600">Markah Anda</p>
                                <p class="text-3xl font-bold text-blue-600">{{ $submission->total_score }}</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded">
                                <p class="text-sm text-gray-600">Tarikh Hantar</p>
                                <p class="font-semibold">{{ $submission->submitted_at->format('d/m/Y') }}</p>
                                <p class="text-xs text-gray-500">{{ $submission->submitted_at->format('h:i A') }}</p>
                            </div>
                            <div class="bg-green-50 p-3 rounded">
                                <p class="text-sm text-gray-600">Tarikh Keluaran</p>
                                <p class="font-semibold">{{ $submission->released_at->format('d/m/Y') }}</p>
                                <p class="text-xs text-gray-500">{{ $submission->released_at->format('h:i A') }}</p>
                            </div>
                            <div class="bg-purple-50 p-3 rounded">
                                <p class="text-sm text-gray-600">Jumlah Soalan</p>
                                <p class="text-2xl font-bold text-purple-600">{{ $answers->count() }}</p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('student.exam.results') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-4">
                        Kembali
                    </a>
                </div>
            </div>

            <!-- Questions and Answers -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Jawapan Anda</h3>

                <div class="space-y-6">
                    @foreach($answers as $index => $answer)
                        <div class="border border-gray-200 rounded-lg p-5">
                            <!-- Question Number and Marks -->
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-semibold">
                                        Soalan {{ $index + 1 }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        ({{ ucfirst($answer->question->type) }})
                                    </span>
                                </div>
                                <div class="text-right">
                                    @if($answer->marks !== null)
                                        <span class="text-lg font-bold {{ $answer->marks > 0 ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $answer->marks }} markah
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-500">Belum dinilai</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Question Text -->
                            <div class="mb-4">
                                <p class="text-gray-800 font-medium mb-2">{{ $answer->question->question_text }}</p>
                            </div>

                            @if($answer->question->type === 'objektif')
                                <!-- Objective Question - Show Options -->
                                <div class="space-y-2">
                                    @foreach(['A', 'B', 'C', 'D'] as $option)
                                        @php
                                            $optionField = 'option_' . strtolower($option);
                                            $isStudentAnswer = strtoupper($answer->selected_option) === $option;
                                            $isCorrectAnswer = strtoupper($answer->question->correct_answer) === $option;
                                        @endphp

                                        @if($answer->question->$optionField)
                                            <div class="flex items-center p-3 rounded
                                                @if($isCorrectAnswer && $isStudentAnswer)
                                                    bg-green-100 border-2 border-green-500
                                                @elseif($isCorrectAnswer)
                                                    bg-green-50 border border-green-300
                                                @elseif($isStudentAnswer)
                                                    bg-red-100 border-2 border-red-500
                                                @else
                                                    bg-gray-50 border border-gray-200
                                                @endif
                                            ">
                                                <span class="font-semibold mr-3">{{ $option }}.</span>
                                                <span>{{ $answer->question->$optionField }}</span>

                                                @if($isCorrectAnswer && $isStudentAnswer)
                                                    <span class="ml-auto text-green-600 font-semibold">✓ Jawapan Anda (Betul)</span>
                                                @elseif($isCorrectAnswer)
                                                    <span class="ml-auto text-green-600 font-semibold">✓ Jawapan Betul</span>
                                                @elseif($isStudentAnswer)
                                                    <span class="ml-auto text-red-600 font-semibold">✗ Jawapan Anda (Salah)</span>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <!-- Subjective Question - Show Answer Text -->
                                <div class="space-y-3">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-700 mb-2">Jawapan Anda:</p>
                                        <div class="bg-gray-50 border border-gray-200 rounded p-4">
                                            <p class="text-gray-800 whitespace-pre-wrap">{{ $answer->answer_text ?? '-' }}</p>
                                        </div>
                                    </div>

                                    @if($answer->question->sample_answer)
                                        <div>
                                            <p class="text-sm font-semibold text-gray-700 mb-2">Jawapan Contoh:</p>
                                            <div class="bg-blue-50 border border-blue-200 rounded p-4">
                                                <p class="text-gray-800 whitespace-pre-wrap">{{ $answer->question->sample_answer }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
