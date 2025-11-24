<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📝 Semakan Jawapan - {{ $user->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4">
            <!-- Student & Exam Info -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-1">{{ $exam->title }}</h3>
                        <p class="text-gray-600 mb-3">Pelajar: <span class="font-semibold">{{ $user->name }}</span> ({{ $user->email }})</p>
                        <div class="flex gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Tarikh Hantar:</span>
                                <span class="font-semibold">{{ $submission->submitted_at->format('d/m/Y h:i A') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Jumlah Markah:</span>
                                <span class="text-xl font-bold text-blue-600 ml-2">
                                    {{ $submission->total_score ?? 0 }}
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-600">Status:</span>
                                @if($submission->is_released)
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold ml-1">
                                        ✓ Dikeluarkan
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-semibold ml-1">
                                        🔒 Belum Dikeluarkan
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        @php
                            $totalAnswers = $answers->count();
                            $gradedAnswers = $answers->filter(fn($a) => $a->marks !== null)->count();
                            $isFullyGraded = $totalAnswers === $gradedAnswers;
                        @endphp

                        @if($isFullyGraded && !$submission->is_released)
                            <form method="POST" action="{{ route('admin.exams.releaseMarks', [$exam->id, $user->id]) }}" onsubmit="return confirm('Adakah anda pasti ingin mengeluarkan markah kepada pelajar ini?');">
                                @csrf
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                                    📢 Keluarkan Markah
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.exams.submissions', $exam->id) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Objective Questions -->
            @if($objectiveQuestions->count() > 0)
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-blue-500">
                        Bahagian A: Soalan Objektif
                    </h3>

                    <div class="space-y-6">
                        @foreach($objectiveQuestions as $index => $question)
                            @php
                                $answer = $answers->get($question->id);
                                $isCorrect = $answer && $answer->selected_option &&
                                            strtoupper($answer->selected_option) === strtoupper($question->correct_answer);
                            @endphp

                            <div class="p-4 rounded-lg {{ $isCorrect ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
                                <div class="flex justify-between items-start mb-3">
                                    <p class="font-semibold text-gray-800">{{ $index + 1 }}. {{ $question->question_text }}</p>
                                    <span class="text-sm font-semibold px-3 py-1 rounded {{ $isCorrect ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                        {{ $isCorrect ? '✓ Betul' : '✗ Salah' }}
                                    </span>
                                </div>

                                <div class="ml-4 space-y-1 text-sm">
                                    @foreach(['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d] as $letter => $option)
                                        @if($option)
                                            <div class="flex items-center p-2 rounded
                                                {{ $answer && strtoupper($answer->selected_option) === $letter ? 'bg-blue-100 font-semibold' : '' }}
                                                {{ strtoupper($question->correct_answer) === $letter ? 'bg-green-100' : '' }}">
                                                <span class="mr-2">{{ $letter }}.</span>
                                                <span>{{ $option }}</span>
                                                @if($answer && strtoupper($answer->selected_option) === $letter)
                                                    <span class="ml-2 text-blue-600">(Jawapan Pelajar)</span>
                                                @endif
                                                @if(strtoupper($question->correct_answer) === $letter)
                                                    <span class="ml-2 text-green-600 font-semibold">(Jawapan Betul)</span>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <div class="mt-3 text-sm">
                                    <span class="font-semibold">Markah:</span>
                                    <span class="ml-2 text-lg font-bold">{{ $answer->marks ?? 0 }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Subjective Questions -->
            @if($subjectiveQuestions->count() > 0)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-green-500">
                        Bahagian B: Soalan Subjektif
                    </h3>

                    <div class="space-y-6">
                        @foreach($subjectiveQuestions as $index => $question)
                            @php
                                $answer = $answers->get($question->id);
                            @endphp

                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <p class="font-semibold text-gray-800 mb-3">
                                    {{ $objectiveQuestions->count() + $index + 1 }}. {{ $question->question_text }}
                                </p>

                                <div class="mb-4">
                                    <p class="text-sm font-semibold text-gray-700 mb-2">Jawapan Pelajar:</p>
                                    <div class="bg-white border border-gray-300 rounded-lg p-3 min-h-[100px]">
                                        @if($answer && $answer->answer_text)
                                            <p class="text-gray-800 whitespace-pre-wrap">{{ $answer->answer_text }}</p>
                                        @else
                                            <p class="text-gray-400 italic">Tiada jawapan</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Grading Form -->
                                @if($answer)
                                    <form method="POST" action="{{ route('admin.exams.gradeAnswer', $answer->id) }}" class="flex items-end gap-3">
                                        @csrf
                                        <div class="flex-1">
                                            <label for="marks_{{ $answer->id }}" class="block text-sm font-semibold text-gray-700 mb-1">
                                                Markah:
                                            </label>
                                            <input type="number"
                                                   name="marks"
                                                   id="marks_{{ $answer->id }}"
                                                   value="{{ $answer->marks ?? 0 }}"
                                                   min="0"
                                                   step="0.5"
                                                   class="w-32 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                   required>
                                        </div>
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                            Simpan Markah
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Summary -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mt-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800">Ringkasan Markah</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Jumlah soalan dijawab: {{ $answers->count() }} / {{ $exam->questions->count() }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Jumlah Markah</p>
                        <p class="text-4xl font-bold text-blue-600">{{ $submission->total_score ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
