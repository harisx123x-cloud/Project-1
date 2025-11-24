<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📝 {{ $exam->title }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto px-4">
            <div class="bg-white rounded-lg shadow-lg p-6"
                 x-data="examTimer(@if($exam->end_time)'{{ $exam->end_time }}'@else null @endif)"
                 x-init="init()">
                <!-- Exam Header -->
                <div class="mb-6 pb-4 border-b">
                    <h3 class="text-2xl font-bold text-blue-600 mb-2">{{ $exam->title }}</h3>
                    @if($exam->description)
                        <p class="text-gray-600 mb-3">{{ $exam->description }}</p>
                    @endif

                    <div class="flex flex-wrap gap-4 text-sm">
                        <div class="flex items-center text-gray-700">
                            <span class="font-semibold mr-2">📊 Jumlah Soalan:</span>
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $exam->questions->count() }}</span>
                        </div>

                        @if($exam->end_time)
                            <div class="flex items-center text-red-600">
                                <span class="font-semibold mr-2">⏰ Tamat:</span>
                                <span>{{ \Carbon\Carbon::parse($exam->end_time)->format('d/m/Y h:i A') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Timer (if exam has end time) -->
                @if($exam->end_time)
                    <div id="exam-timer" class="text-center text-lg font-semibold mb-6 p-4 bg-red-50 rounded-lg" x-show="examStarted">
                        <span class="text-red-600">⏱️ Masa Baki: <span x-text="timeDisplay"></span></span>
                    </div>
                @endif

                <!-- Start Section -->
                <div id="start-section" class="text-center py-8" x-show="!examStarted">
                    <p class="text-gray-700 mb-6 text-lg">Klik butang di bawah untuk memulakan peperiksaan.</p>
                    <p class="text-gray-600 mb-6">Pastikan anda bersedia sebelum mula.</p>
                    <button @click="startExam()" type="button" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold text-lg">
                        🚀 Mula Peperiksaan
                    </button>
                </div>

                <!-- Exam Form (hidden initially) -->
                <form id="exam-form" x-show="examStarted" method="POST" action="{{ route('student.exam.submit', $exam->id) }}" @submit="confirmSubmit($event)">
                    @csrf

                    @php
                        $objectiveQuestions = $exam->questions->where('type', 'objektif');
                        $subjectiveQuestions = $exam->questions->where('type', 'subjektif');
                    @endphp

                    <!-- Objective Questions -->
                    @if($objectiveQuestions->count() > 0)
                        <div class="mb-8">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-blue-500">
                                Bahagian A: Soalan Objektif
                            </h3>

                            <div class="space-y-6">
                                @foreach($objectiveQuestions as $index => $question)
                                    <div class="p-4 bg-gray-50 rounded-lg">
                                        <p class="font-semibold text-gray-800 mb-3">{{ $index + 1 }}. {{ $question->question_text }}</p>
                                        <div class="space-y-2 ml-4">
                                            @foreach(['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d] as $letter => $option)
                                                @if($option)
                                                    <label class="flex items-center p-2 hover:bg-gray-100 rounded cursor-pointer">
                                                        <input type="radio" name="question_{{ $question->id }}" value="{{ $letter }}" class="mr-3" required>
                                                        <span>{{ $letter }}. {{ $option }}</span>
                                                    </label>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Subjective Questions -->
                    @if($subjectiveQuestions->count() > 0)
                        <div class="mb-8">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-green-500">
                                Bahagian B: Soalan Subjektif
                            </h3>

                            <div class="space-y-6">
                                @foreach($subjectiveQuestions as $index => $question)
                                    <div class="p-4 bg-gray-50 rounded-lg">
                                        <p class="font-semibold text-gray-800 mb-3">
                                            {{ $objectiveQuestions->count() + $index + 1 }}. {{ $question->question_text }}
                                        </p>
                                        <textarea
                                            name="question_{{ $question->id }}"
                                            rows="5"
                                            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                            placeholder="Taip jawapan anda di sini..."
                                            required></textarea>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <div class="text-center mt-8 pt-6 border-t">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold text-lg">
                            ✅ Hantar Jawapan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function examTimer(endTime) {
            return {
                examStarted: false,
                examEndTime: endTime ? new Date(endTime).getTime() : null,
                timeDisplay: '',
                timerInterval: null,

                init() {
                    // Prevent leaving page during exam
                    window.addEventListener('beforeunload', (e) => {
                        if (this.examStarted) {
                            e.preventDefault();
                            e.returnValue = '';
                        }
                    });
                },

                startExam() {
                    this.examStarted = true;

                    if (this.examEndTime) {
                        this.updateTimer();
                        this.timerInterval = setInterval(() => {
                            this.updateTimer();
                        }, 1000);
                    }
                },

                updateTimer() {
                    const now = new Date().getTime();
                    const timeLeft = this.examEndTime - now;

                    if (timeLeft <= 0) {
                        this.timeDisplay = "Masa telah tamat!";
                        clearInterval(this.timerInterval);

                        // Auto submit the form
                        this.$nextTick(() => {
                            document.getElementById('exam-form').submit();
                        });
                        return;
                    }

                    const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

                    this.timeDisplay =
                        (hours > 0 ? hours + " jam " : "") +
                        minutes + " minit " + seconds + " saat";
                },

                confirmSubmit(event) {
                    if (!confirm('Adakah anda pasti ingin menghantar jawapan? Anda tidak boleh mengubah jawapan selepas ini.')) {
                        event.preventDefault();
                        return false;
                    }
                    return true;
                }
            }
        }
    </script>
</x-app-layout>
