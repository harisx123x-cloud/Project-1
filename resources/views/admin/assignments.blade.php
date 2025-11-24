<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Senarai Tugasan</h2>
    </x-slot>

    <div class="p-6 max-w-4xl mx-auto bg-white rounded shadow">
        <h3 class="text-lg font-semibold mb-4">{{ isset($assignment) ? 'Edit Tugasan' : 'Tambah Tugasan Baru' }}</h3>

        <form method="POST" action="{{ isset($assignment) ? route('admin.assignments.update', $assignment->id) : route('admin.assignments.store') }}" enctype="multipart/form-data" class="mb-6">
            @csrf
            @if(isset($assignment))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Tajuk Tugasan</label>
                <input type="text" name="title" id="title" placeholder="Tajuk Tugasan"
                       value="{{ old('title', $assignment->title ?? '') }}"
                       class="border p-2 w-full rounded" required>
            </div>

            <div class="mb-3">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Penerangan Tugasan</label>
                <textarea name="description" id="description" placeholder="Penerangan Tugasan" rows="4"
                          class="border p-2 w-full rounded">{{ old('description', $assignment->description ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Tarikh Akhir</label>
                <input type="date" name="due_date" id="due_date"
                       value="{{ old('due_date', isset($assignment) ? \Carbon\Carbon::parse($assignment->due_date)->format('Y-m-d') : '') }}"
                       class="border p-2 w-full rounded" required>
            </div>

            @if(isset($assignment) && $assignment->getMedia('attachments')->count() > 0)
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lampiran Sedia Ada</label                    <div class="bg-gray-50 border border-gray-200 rounded p-3 space-y-2">
                        @foreach($assignment->getMedia('attachments') as $media)
                            <div class="flex items-center gap-2">
                                <span class="text-sm flex items-center gap-1"> 
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                    {{ $media->file_name }}
                                </span>
                                <div class="flex gap-1">
                                    <a href="{{ route('media.view', $media->id) }}" target="_blank" class="text-blue-600 hover:underline text-xs px-2 py-1 bg-blue-50 rounded">Lihat</a>
                                    <a href="{{ route('media.download', $media->id) }}" class="text-green-600 hover:underline text-xs px-2 py-1 bg-green-50 rounded">Muat Turun</a>
                                </div>
                                <span class="text-xs text-gray-500">({{ $media->human_readable_size }})</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mb-3">
                <label for="attachments" class="block text-sm font-medium text-gray-700 mb-1">
                    {{ isset($assignment) ? 'Tambah Lampiran Baru' : 'Lampiran (Dokumen/Imej)' }}
                </label>
                <input type="file" name="attachments[]" id="attachments" multiple
                       class="border p-2 w-full rounded"
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.zip">
                <p class="text-xs text-gray-500 mt-1">Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT, JPG, PNG, ZIP (Max: 10MB setiap fail)</p>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    {{ isset($assignment) ? 'Kemaskini Tugasan' : 'Tambah Tugasan' }}
                </button>

                @if(isset($assignment))
                    <a href="{{ route('admin.assignments') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Batal
                    </a>
                @endif
            </div>
        </form>

        @if(session('success'))
            <p class="text-green-600 mb-4">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!isset($assignment))
        <hr class="my-6">
        @endif

        <table class="w-full border mt-4">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 text-left">Tajuk</th>
                    <th class="p-2 text-left">Tarikh Hantar</th>
                    <th class="p-2 text-left">Lampiran</th>
                    <th class="p-2 text-left">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assignments as $a)
                <tr class="border-t">
                    <td class="p-2">
                        <strong>{{ $a->title }}</strong>
                        @if($a->description)
                            <p class="text-sm text-gray-600">{{ Str::limit($a->description, 50) }}</p>
                        @endif
                    </td>
                    <td class="p-2">{{ \Carbon\Carbon::parse($a->due_date)->format('d/m/Y') }}</td>
                    <td class="p-2">
                        @if($a->getMedia('attachments')->count() > 0)
                            <div class="space-y-1">
                                @foreach($a->getMedia('attachments') as $media)
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm text-gray-700">{{ $media->file_name }}</span>
                                        <div class="flex gap-1">
                                            <a href="{{ route('media.view', $media->id) }}" target="_blank" class="text-blue-600 hover:underline text-xs px-1 py-0.5 bg-blue-50 rounded">Lihat</a>
                                            <a href="{{ route('media.download', $media->id) }}" class="text-green-600 hover:underline text-xs px-1 py-0.5 bg-green-50 rounded">Muat</a>
                                        </div>
                                        <span class="text-xs text-gray-500">({{ $media->human_readable_size }})</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <span class="text-gray-400 text-sm">Tiada</span>
                        @endif
                    </td>
                    <td class="p-2">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.assignments.submissions', $a->id) }}"
                               class="text-blue-600 hover:underline">
                                Lihat Jawapan
                            </a>
                            <a href="{{ route('admin.assignments.edit', $a->id) }}"
                               class="text-green-600 hover:underline">
                                Kemaskini
                            </a>
                            <form method="POST" action="{{ route('admin.assignments.destroy', $a->id) }}"
                                  onsubmit="return confirm('Adakah anda pasti ingin memadam tugasan ini? Semua penyerahan pelajar juga akan dipadam.');"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    Padam
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
