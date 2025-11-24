<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Markah Peperiksaan - {{ $exam->title ?? 'Exam' }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
        .center { text-align: center; }
        h1,h2 { margin: 0; }
        .meta { margin-top: 8px; }
    </style>
</head>
<body>
    <h1>Markah Peperiksaan</h1>
    <h2>{{ $exam->title ?? '---' }}</h2>
    <div class="meta">Tarikh: {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th class="center">#</th>
                <th>NDP</th>
                <th>ID Pengguna</th>
                <th>Nama</th>
                <th class="center">Markah</th>
                <th class="center">Dikeluarkan?</th>
            </tr>
        </thead>
        <tbody>
            @foreach($submissions as $i => $sub)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $sub->user->ndp ?? '-' }}</td>
                    <td>{{ $sub->user->email ?? $sub->user->id }}</td>
                    <td>{{ $sub->user->name ?? '-' }}</td>
                    <td class="center">{{ $sub->total_score ?? '-' }}</td>
                    <td class="center">{{ $sub->is_released ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>