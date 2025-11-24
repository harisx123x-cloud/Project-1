<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">➕ Tambah Soalan - {{ $exam->title }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto px-4">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Borang Tambah Soalan</h3>
                    <a href="{{ route('admin.exams.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm">
                        Kembali ke Senarai
                    </a>
                </div>

                <form method="POST" action="{{ route('admin.exams.storeQuestion', $exam->id) }}" id="questionForm">
                    @csrf

                    <!-- Question Type -->
                    <div class="mb-4">
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Jenis Soalan</label>
                        <select name="type" id="type"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('type') border-red-500 @enderror"
                            required onchange="toggleQuestionType()">
                            <option value="">Pilih Jenis Soalan</option>
                            <option value="objektif" {{ old('type') === 'objektif' ? 'selected' : '' }}>Objektif (Pilihan Berganda)</option>
                            <option value="subjektif" {{ old('type') === 'subjektif' ? 'selected' : '' }}>Subjektif (Jawapan Terbuka)</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Question Text -->
                    <div class="mb-4">
                        <label for="question_text" class="block text-sm font-medium text-gray-700 mb-2">Soalan</label>
                        <textarea name="question_text" id="question_text" rows="4"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('question_text') border-red-500 @enderror"
                            required>{{ old('question_text') }}</textarea>
                        @error('question_text')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Options for Objektif Questions -->
                    <div id="optionsSection" style="display: none;">
                        <h4 class="text-md font-semibold text-gray-700 mb-3">Pilihan Jawapan</h4>

                        <!-- Option A -->
                        <div class="mb-3">
                            <label for="option_a" class="block text-sm font-medium text-gray-700 mb-1">A.</label>
                            <input type="text" name="option_a" id="option_a" value="{{ old('option_a') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('option_a') border-red-500 @enderror">
                            @error('option_a')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Option B -->
                        <div class="mb-3">
                            <label for="option_b" class="block text-sm font-medium text-gray-700 mb-1">B.</label>
                            <input type="text" name="option_b" id="option_b" value="{{ old('option_b') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('option_b') border-red-500 @enderror">
                            @error('option_b')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Option C -->
                        <div class="mb-3">
                            <label for="option_c" class="block text-sm font-medium text-gray-700 mb-1">C.</label>
                            <input type="text" name="option_c" id="option_c" value="{{ old('option_c') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('option_c') border-red-500 @enderror">
                            @error('option_c')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Option D -->
                        <div class="mb-4">
                            <label for="option_d" class="block text-sm font-medium text-gray-700 mb-1">D.</label>
                            <input type="text" name="option_d" id="option_d" value="{{ old('option_d') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('option_d') border-red-500 @enderror">
                            @error('option_d')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Correct Answer -->
                        <div class="mb-4">
                            <label for="correct_answer" class="block text-sm font-medium text-gray-700 mb-2">Jawapan Betul</label>
                            <select name="correct_answer" id="correct_answer"
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('correct_answer') border-red-500 @enderror">
                                <option value="">Pilih Jawapan Betul</option>
                                <option value="A" {{ old('correct_answer') === 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ old('correct_answer') === 'B' ? 'selected' : '' }}>B</option>
                                <option value="C" {{ old('correct_answer') === 'C' ? 'selected' : '' }}>C</option>
                                <option value="D" {{ old('correct_answer') === 'D' ? 'selected' : '' }}>D</option>
                            </select>
                            @error('correct_answer')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                            Tambah Soalan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Display existing questions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Senarai Soalan ({{ $exam->questions->count() }})</h3>

                @forelse($exam->questions as $index => $question)
                    <div class="border-b border-gray-200 pb-4 mb-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $index + 1 }}. {{ $question->question_text }}</p>
                                <span class="inline-block mt-2 px-2 py-1 text-xs rounded {{ $question->type === 'objektif' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                    {{ ucfirst($question->type) }}
                                </span>

                                @if($question->type === 'objektif')
                                    <div class="mt-3 space-y-1 text-sm text-gray-600">
                                        <p>A. {{ $question->option_a }}</p>
                                        <p>B. {{ $question->option_b }}</p>
                                        <p>C. {{ $question->option_c }}</p>
                                        <p>D. {{ $question->option_d }}</p>
                                        <p class="mt-2 font-semibold text-green-600">Jawapan: {{ $question->correct_answer }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada soalan ditambah.</p>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function toggleQuestionType() {
            const type = document.getElementById('type').value;
            const optionsSection = document.getElementById('optionsSection');

            if (type === 'objektif') {
                optionsSection.style.display = 'block';
                // Make options required
                document.getElementById('option_a').setAttribute('required', 'required');
                document.getElementById('option_b').setAttribute('required', 'required');
                document.getElementById('option_c').setAttribute('required', 'required');
                document.getElementById('option_d').setAttribute('required', 'required');
                document.getElementById('correct_answer').setAttribute('required', 'required');
            } else {
                optionsSection.style.display = 'none';
                // Remove required attribute
                document.getElementById('option_a').removeAttribute('required');
                document.getElementById('option_b').removeAttribute('required');
                document.getElementById('option_c').removeAttribute('required');
                document.getElementById('option_d').removeAttribute('required');
                document.getElementById('correct_answer').removeAttribute('required');
            }
        }

        // Check on page load if type is already selected
        document.addEventListener('DOMContentLoaded', function() {
            toggleQuestionType();
        });
    </script>
</x-app-layout>
