<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Senarai Tugasan</h2>
    </x-slot>

    <div class="p-6 max-w-6xl mx-auto">
        @if(session('success'))
            <p class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</p>
        @endif

        <table class="w-full border mt-4">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">Tugasan</th>
                    <th class="p-2 text-left">Tarikh Hantar</th>
                    <th class="p-2 text-left">Lampiran Tugasan</th>
                    <th class="p-2 text-left">Fail Anda</th>
                    <th class="p-2 text-left">Status</th>
                    <th class="p-2 text-left">Markah</th>
                    <th class="p-2 text-left">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assignments as $assignment)
                    @php
                        $submission = $assignment->submissions->first();
                    @endphp
                    <tr class="border-t">
                        <td class="p-2">
                            <strong>{{ $assignment->title }}</strong>
                            @if($assignment->description)
                                <p class="text-sm text-gray-600 mt-1">{{ $assignment->description }}</p>
                            @endif
                        </td>
                        <td class="p-2">{{ \Carbon\Carbon::parse($assignment->due_date)->format('d/m/Y') }}</td>
                        <td class="p-2">
                            @if($assignment->getMedia('attachments')->count() > 0)
                                <div class="space-y-1">
                                    @foreach($assignment->getMedia('attachments') as $media)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span class="text-sm text-gray-700">{{ $media->file_name }}</span>
                                            <div class="flex gap-1">
                                                <a href="{{ route('media.view', $media->id) }}" target="_blank" class="text-blue-600 hover:underline text-xs px-1 py-0.5 bg-blue-50 rounded">Lihat</a>
                                                <a href="{{ route('media.download', $media->id) }}" class="text-green-600 hover:underline text-xs px-1 py-0.5 bg-green-50 rounded">Muat</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 text-sm">Tiada</span>
                            @endif
                        </td>
                        <td class="p-2">
                            @if($submission)
                                 <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="text-blue-600 hover:underline">
                                    Lihat Fail
                                </a>
                            @else
                                Belum Dihantar
                            @endif
                        </td>
                        <td class="p-2">{{ $submission->status ?? 'Belum Hantar' }}</td>
                        <td class="p-2">{{ $submission->marks ?? '-' }}</td>
                        <td class="p-2">
                            @if(!$submission)
                                <form method="POST" action="{{ route('student.assignment.store', $assignment->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="flex items-center gap-2">
                                        <input type="file" name="file" accept=".pdf,.docx,.zip" class="border p-1 rounded w-64 text-sm" required>
                                        <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                            Hantar
                                        </button>
                                    </div>
                                    @error('file')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </form>
                            @else
                                <span class="text-green-600 font-semibold">Sudah Hantar</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
