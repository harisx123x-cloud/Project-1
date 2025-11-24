@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded-lg shadow-lg mt-6">
    <h2 class="text-3xl font-bold text-blue-600 mb-4 text-center">📝 Peperiksaan Akhir — Sistem Rangkaian Komputer</h2>

    <!-- Paparan masa -->
    <div id="exam-timer" class="text-center text-lg text-red-600 font-semibold mb-4">
        Masa Baki: <span id="time">30:00</span>
    </div>

    <!-- Paparan sebelum mula -->
    <div id="start-section" class="text-center">
        <p class="text-gray-700 mb-4">Klik butang di bawah untuk memulakan peperiksaan. Pastikan anda bersedia sebelum mula.</p>
        <button onclick="startExam()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
            Mula Peperiksaan
        </button>
    </div>

    <!-- Borang peperiksaan (disembunyikan sebelum mula) -->
    <form id="exam-form" class="hidden" onsubmit="submitExam(event)">
        <!-- Soalan objektif -->
        <div class="mt-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Bahagian A: Objektif (5 markah)</h3>

            <div class="space-y-4">
                <div>
                    <p class="font-medium">1. Apakah fungsi utama router?</p>
                    <label><input type="radio" name="q1" value="a"> Menghubungkan dua rangkaian berbeza</label><br>
                    <label><input type="radio" name="q1" value="b"> Menyimpan data pengguna</label><br>
                    <label><input type="radio" name="q1" value="c"> Menghasilkan IP address baru</label><br>
                    <label><input type="radio" name="q1" value="d"> Menyulitkan data</label>
                </div>

                <div>
                    <p class="font-medium">2. Port manakah digunakan untuk HTTP?</p>
                    <label><input type="radio" name="q2" value="a"> 22</label><br>
                    <label><input type="radio" name="q2" value="b"> 25</label><br>
                    <label><input type="radio" name="q2" value="c"> 80</label><br>
                    <label><input type="radio" name="q2" value="d"> 443</label>
                </div>

                <div>
                    <p class="font-medium">3. OSI Layer manakah yang menguruskan penghantaran data secara end-to-end?</p>
                    <label><input type="radio" name="q3" value="a"> Network Layer</label><br>
                    <label><input type="radio" name="q3" value="b"> Transport Layer</label><br>
                    <label><input type="radio" name="q3" value="c"> Data Link Layer</label><br>
                    <label><input type="radio" name="q3" value="d"> Application Layer</label>
                </div>
            </div>
        </div>

        <!-- Soalan subjektif -->
        <div class="mt-8">
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Bahagian B: Subjektif (10 markah)</h3>

            <div class="space-y-4">
                <div>
                    <p class="font-medium">4. Terangkan perbezaan antara IP statik dan IP dinamik.</p>
                    <textarea name="q4" rows="4" class="w-full border rounded p-2" required></textarea>
                </div>

                <div>
                    <p class="font-medium">5. Nyatakan langkah-langkah konfigurasi asas router Cisco.</p>
                    <textarea name="q5" rows="4" class="w-full border rounded p-2" required></textarea>
                </div>
            </div>
        </div>

        <!-- Button Hantar -->
        <div class="text-center mt-6">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold">
                Hantar Jawapan
            </button>
        </div>
    </form>

    <!-- Paparan selepas hantar -->
    <div id="submitted-section" class="hidden text-center mt-6">
        <h3 class="text-2xl font-bold text-green-600 mb-3">🎉 Jawapan anda telah dihantar!</h3>
        <p class="text-gray-700">Terima kasih kerana menyertai peperiksaan ini. Keputusan akan diumumkan kemudian.</p>
    </div>
</div>

<!-- Script peperiksaan -->
<script>
let timerInterval;
let timeRemaining = 30 * 60; // 30 minit

function startExam() {
    document.getElementById('start-section').classList.add('hidden');
    document.getElementById('exam-form').classList.remove('hidden');

    // Timer berjalan
    timerInterval = setInterval(updateTimer, 1000);
}

function updateTimer() {
    const minutes = Math.floor(timeRemaining / 60);
    const seconds = timeRemaining % 60;
    document.getElementById('time').textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;

    if (timeRemaining <= 0) {
        clearInterval(timerInterval);
        submitExam();
    }
    timeRemaining--;
}

function submitExam(event) {
    if (event) event.preventDefault();

    clearInterval(timerInterval);
    document.getElementById('exam-form').classList.add('hidden');
    document.getElementById('submitted-section').classList.remove('hidden');
}
</script>
@endsection
