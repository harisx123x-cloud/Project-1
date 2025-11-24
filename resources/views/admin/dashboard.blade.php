@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">📊 Dashboard Admin</h1>

    @if($dbError)
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            Ralat pangkalan data. Sila semak log untuk maklumat lanjut.
        </div>
    @endif

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Total Students -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Jumlah Pelajar</p>
                    <p class="text-3xl font-bold mt-2">{{ $totalStudents }}</p>
                    <p class="text-blue-100 text-xs mt-2">+{{ $recentStudents }} baru (30 hari)</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Exams -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Jumlah Peperiksaan</p>
                    <p class="text-3xl font-bold mt-2">{{ $totalExams }}</p>
                    <p class="text-green-100 text-xs mt-2">{{ $activeExams }} aktif</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Assignments -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Jumlah Tugasan</p>
                    <p class="text-3xl font-bold mt-2">{{ $totalAssignments }}</p>
                    <p class="text-purple-100 text-xs mt-2">{{ $totalAssignmentSubmissions }} penyerahan</p>
                </div>
                <div class="bg-purple-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Reviews -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Menunggu Semakan</p>
                    <p class="text-3xl font-bold mt-2">{{ $pendingReview + $pendingGrading }}</p>
                    <p class="text-orange-100 text-xs mt-2">{{ $pendingGrading }} peperiksaan, {{ $pendingReview }} tugasan</p>
                </div>
                <div class="bg-orange-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Exam Statistics -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Statistik Peperiksaan
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-600">Jumlah Penyerahan</span>
                    <span class="font-bold text-gray-800">{{ $totalExamSubmissions }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-600">Purata Markah</span>
                    <span class="font-bold text-blue-600">{{ number_format($averageExamScore ?? 0, 1) }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-600">Keputusan Dikeluarkan</span>
                    <span class="font-bold text-green-600">{{ $releasedResults }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-600">Belum Dinilai Sepenuhnya</span>
                    <span class="font-bold text-orange-600">{{ $pendingGrading }}</span>
                </div>
            </div>
        </div>

        <!-- Assignment Statistics -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Statistik Tugasan
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-600">Jumlah Penyerahan</span>
                    <span class="font-bold text-gray-800">{{ $totalAssignmentSubmissions }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-600">Purata Markah</span>
                    <span class="font-bold text-purple-600">{{ number_format($averageAssignmentScore ?? 0, 1) }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-600">Menunggu Semakan</span>
                    <span class="font-bold text-orange-600">{{ $pendingReview }}</span>
                </div>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                    <span class="text-gray-600">Kadar Penyerahan</span>
                        <span class="font-bold text-green-600">
                        {{ ($totalAssignments * $totalStudents) > 0 ? number_format(($totalAssignmentSubmissions / ($totalAssignments * $totalStudents)) * 100, 1) : 0 }}%
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Submission Trends Chart -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
            </svg>
            Trend Penyerahan (7 Hari Terakhir)
        </h3>
        <div class="flex items-end justify-between h-64 gap-2">
            @foreach($submissionTrends as $trend)
                <div class="flex-1 flex flex-col items-center">
                    <div class="w-full flex flex-col items-center gap-1 mb-2">
                        @if($trend['exams'] > 0)
                            <div class="w-full bg-green-500 rounded-t" style="height: {{ min($trend['exams'] * 20, 200) }}px" title="Peperiksaan: {{ $trend['exams'] }}"></div>
                        @endif
                        @if($trend['assignments'] > 0)
                            <div class="w-full bg-purple-500 rounded-t" style="height: {{ min($trend['assignments'] * 20, 200) }}px" title="Tugasan: {{ $trend['assignments'] }}"></div>
                        @endif
                        @if($trend['exams'] == 0 && $trend['assignments'] == 0)
                            <div class="w-full bg-gray-200 rounded" style="height: 4px"></div>
                        @endif
                    </div>
                    <p class="text-xs text-gray-600 text-center">{{ $trend['date'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="flex justify-center gap-6 mt-4">
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 bg-green-500 rounded"></div>
                <span class="text-sm text-gray-600">Peperiksaan</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 bg-purple-500 rounded"></div>
                <span class="text-sm text-gray-600">Tugasan</span>
            </div>
        </div>
    </div>

    <!-- Top Students and Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Top Students -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                </svg>
                Pelajar Terbaik (Peperiksaan)
            </h3>
            <div class="space-y-3">
                @forelse($topStudents as $index => $student)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded hover:bg-gray-100 transition">
                        <div class="flex items-center gap-3">
                            <span class="flex items-center justify-center w-8 h-8 rounded-full
                                @if($index === 0) bg-yellow-100 text-yellow-600
                                @elseif($index === 1) bg-gray-100 text-gray-600
                                @elseif($index === 2) bg-orange-100 text-orange-600
                                @else bg-blue-50 text-blue-600
                                @endif font-bold text-sm">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $student->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $student->user->email }}</p>
                            </div>
                        </div>
                        <span class="font-bold text-green-600">{{ number_format($student->avg_score, 1) }}</span>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Tiada data lagi</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Exams -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Peperiksaan Terkini
            </h3>
            <div class="space-y-3">
                @forelse($recentExams as $exam)
                    <div class="p-3 bg-gray-50 rounded hover:bg-gray-100 transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $exam->title }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $exam->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600">{{ $exam->questions_count }} soalan</p>
                                <p class="text-xs text-green-600">{{ $exam->submissions_count }} penyerahan</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.exams.submissions', $exam->id) }}" class="text-blue-600 hover:underline text-xs mt-2 inline-block">
                            Lihat penyerahan →
                        </a>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Tiada peperiksaan lagi</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Assignments -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Tugasan Terkini
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($recentAssignments as $assignment)
                <div class="p-4 bg-gray-50 rounded hover:bg-gray-100 transition">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $assignment->title }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                Tarikh Akhir: {{ \Carbon\Carbon::parse($assignment->due_date)->format('d/m/Y') }}
                            </p>
                        </div>
                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs font-semibold">
                            {{ $assignment->submissions_count }}
                        </span>
                    </div>
                    @if($assignment->description)
                        <p class="text-sm text-gray-600 mb-2">{{ Str::limit($assignment->description, 60) }}</p>
                    @endif
                    <a href="{{ route('admin.assignments.submissions', $assignment->id) }}" class="text-purple-600 hover:underline text-xs">
                        Lihat penyerahan →
                    </a>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4 col-span-2">Tiada tugasan lagi</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
