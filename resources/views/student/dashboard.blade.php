@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <!-- User Info Card -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">{{ Auth::user()->name }}</h1>
                <div class="mt-3 space-y-1 text-blue-100">
                    <p class="text-sm"><span class="font-semibold">NDP:</span> {{ Auth::user()->ndp ?? '-' }}</p>
                    <p class="text-sm"><span class="font-semibold">Semester:</span> {{ Auth::user()->semester ? 'Semester ' . Auth::user()->semester : '-' }}</p>
                </div>
            </div>
            <div class="bg-white bg-opacity-20 rounded-full p-5">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
        </div>
    </div>

    <h1 class="text-3xl font-bold text-gray-800 mb-6">📚 Dashboard Pelajar</h1>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Pending Exams -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Peperiksaan Belum Selesai</p>
                    <p class="text-3xl font-bold mt-2">{{ $pendingExams }}</p>
                    <p class="text-blue-100 text-xs mt-2">{{ $completedExams }}/{{ $totalExams }} selesai</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Average Exam Score -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Purata Markah Peperiksaan</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($averageExamScore ?? 0, 1) }}</p>
                    <p class="text-green-100 text-xs mt-2">{{ $releasedResults }} keputusan dikeluarkan</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Assignments -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Tugasan Belum Selesai</p>
                    <p class="text-3xl font-bold mt-2">{{ $pendingAssignments }}</p>
                    <p class="text-purple-100 text-xs mt-2">{{ $completedAssignments }}/{{ $totalAssignments }} selesai</p>
                </div>
                <div class="bg-purple-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Average Assignment Score -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Purata Markah Tugasan</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($averageAssignmentScore ?? 0, 1) }}</p>
                    <p class="text-orange-100 text-xs mt-2">daripada {{ $completedAssignments }} tugasan</p>
                </div>
                <div class="bg-orange-400 bg-opacity-30 rounded-full p-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Chart and Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Performance Trend -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                </svg>
                Trend Prestasi Peperiksaan (5 Terkini)
            </h3>
            @if($performanceTrend->count() > 0)
                <div class="flex items-end justify-between h-64 gap-2">
                    @foreach($performanceTrend as $result)
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-blue-500 rounded-t hover:bg-blue-600 transition cursor-pointer"
                                 style="height: {{ min($result->total_score * 2.5, 250) }}px"
                                 title="{{ $result->exam->title }}: {{ $result->total_score }} markah">
                            </div>
                            <p class="text-xs text-gray-600 text-center mt-2">{{ number_format($result->total_score, 0) }}</p>
                            <p class="text-xs text-gray-400 text-center">{{ $result->submitted_at->format('d/m') }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="text-sm text-gray-500 mt-4 text-center">Markah daripada 5 peperiksaan terakhir</p>
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <p class="text-gray-500">Belum ada data prestasi</p>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">🚀 Akses Pantas</h3>
            <div class="space-y-3">
                <a href="{{ route('student.exam.index') }}" class="block p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                    <div class="flex items-center">
                        <div class="bg-blue-500 rounded-lg p-2 mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Peperiksaan</p>
                            <p class="text-xs text-gray-600">Lihat & sertai peperiksaan</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('student.exam.results') }}" class="block p-4 bg-green-50 hover:bg-green-100 rounded-lg transition">
                    <div class="flex items-center">
                        <div class="bg-green-500 rounded-lg p-2 mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Keputusan</p>
                            <p class="text-xs text-gray-600">Semak keputusan anda</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('student.assignment') }}" class="block p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                    <div class="flex items-center">
                        <div class="bg-purple-500 rounded-lg p-2 mr-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Tugasan</p>
                            <p class="text-xs text-gray-600">Hantar tugasan anda</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Upcoming Items -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Upcoming Exams -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Peperiksaan Akan Datang
            </h3>
            <div class="space-y-3">
                @forelse($upcomingExams as $exam)
                    <div class="p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $exam->title }}</p>
                                @if($exam->start_time)
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ \Carbon\Carbon::parse($exam->start_time)->format('d/m/Y h:i A') }}
                                    </p>
                                @endif
                                <p class="text-xs text-gray-600 mt-1">{{ $exam->questions_count }} soalan</p>
                            </div>
                            <div class="text-right">
                                @if($exam->hasSubmitted)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">
                                        ✓ Sudah Hantar
                                    </span>
                                @elseif($exam->status === 'active')
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold">
                                        Aktif
                                    </span>
                                @elseif($exam->status === 'upcoming')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-semibold">
                                        Akan Datang
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-semibold">
                                        Tamat
                                    </span>
                                @endif
                            </div>
                        </div>
                        @if(!$exam->hasSubmitted && $exam->status === 'active')
                            <a href="{{ route('student.exam.show', $exam->id) }}" class="text-blue-600 hover:underline text-xs mt-2 inline-block">
                                Mula peperiksaan →
                            </a>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">Tiada peperiksaan akan datang</p>
                @endforelse
            </div>
        </div>

        <!-- Upcoming Assignments -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Tugasan Akan Datang
            </h3>
            <div class="space-y-3">
                @forelse($upcomingAssignments as $assignment)
                    <div class="p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $assignment->title }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Tarikh Akhir: {{ \Carbon\Carbon::parse($assignment->due_date)->format('d/m/Y') }}
                                    <span class="text-orange-600">({{ \Carbon\Carbon::parse($assignment->due_date)->diffForHumans() }})</span>
                                </p>
                            </div>
                            <div class="text-right">
                                @if($assignment->hasSubmitted)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">
                                        ✓ Sudah Hantar
                                    </span>
                                    @if($assignment->submission && $assignment->submission->marks)
                                        <p class="text-xs text-green-600 mt-1">Markah: {{ $assignment->submission->marks }}</p>
                                    @endif
                                @else
                                    <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded text-xs font-semibold">
                                        Belum Hantar
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">Tiada tugasan akan datang</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Results -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
            </svg>
            Keputusan Terkini
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($recentResults as $result)
                <div class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg border border-blue-100">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-semibold text-gray-800">{{ $result->exam->title }}</h4>
                        <span class="text-2xl font-bold text-blue-600">{{ number_format($result->total_score, 0) }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mb-2">Dikeluarkan: {{ $result->released_at->format('d/m/Y') }}</p>
                    <a href="{{ route('student.exam.resultDetail', $result->exam_id) }}" class="text-blue-600 hover:underline text-xs">
                        Lihat butiran →
                    </a>
                </div>
            @empty
                <div class="col-span-3">
                    <p class="text-gray-500 text-center py-8">Tiada keputusan dikeluarkan lagi</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
