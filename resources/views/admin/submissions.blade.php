<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Semak Tugasan: {{ $assignment->title }}
        </h2>
    </x-slot>

    <div class="p-6 max-w-6xl mx-auto bg-white rounded shadow">
        @if(session('success'))
            <p class="text-green-600 mb-4">{{ session('success') }}</p>
        @endif

        <table class="w-full border mt-4">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">Nama Pelajar</th>
                    <th class="p-2 text-left">Fail Tugasan</th>
                    <th class="p-2 text-left">Markah</th>
                    <th class="p-2 text-left">Status</th>
                    <th class="p-2 text-left">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $submission)
                    <tr class="border-t">
                        <td class="p-2">{{ $submission->user->name }}</td>
                        <td class="p-2">
                            <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="text-blue-600 hover:underline">
                                Muat Turun
                            </a>
                        </td>
                        <td class="p-2">
                            {{ $submission->marks ?? '-' }}
                        </td>
                        <td class="p-2">
                            {{ $submission->status }}
                        </td>
                        <td class="p-2">
                            <form method="POST" action="{{ route('admin.submissions.mark', $submission->id) }}" class="flex space-x-2">
                                @csrf
                                <input type="number" name="marks" min="0" max="100" placeholder="Markah" class="border p-1 rounded w-20" required>
                                <select name="status" class="border p-1 rounded">
                                    <option value="Menunggu Semakan" {{ $submission->status == 'Menunggu Semakan' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Lulus" {{ $submission->status == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                    <option value="Gagal" {{ $submission->status == 'Gagal' ? 'selected' : '' }}>Gagal</option>
                                </select>
                                <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">Tiada tugasan dihantar lagi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
