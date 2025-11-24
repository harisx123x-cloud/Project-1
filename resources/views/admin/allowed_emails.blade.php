<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Senarai Email Pelajar</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
            <form method="POST" action="{{ route('admin.allowed_emails.store') }}" class="mb-4 flex space-x-2">
                @csrf
                <input type="text" name="name" placeholder="Nama Pelajar" class="border rounded px-3 py-2 w-1/3">
                <input type="email" name="email" placeholder="Email Pelajar" class="border rounded px-3 py-2 w-1/3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Tambah</button>
            </form>

            @if (session('success'))
                <p class="text-green-600">{{ session('success') }}</p>
            @endif

            <table class="min-w-full border mt-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Nama</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($emails as $email)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $email->name }}</td>
                        <td class="px-4 py-2">{{ $email->email }}</td>
                        <td class="px-4 py-2">
                            <form action="{{ route('admin.allowed_emails.destroy', $email->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Padam</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
