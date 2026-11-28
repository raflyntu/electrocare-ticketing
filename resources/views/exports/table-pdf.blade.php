<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }} — ElectroCare</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E293B; }
        .header { background: #0F172A; color: #FFFFFF; padding: 14px 18px; border-radius: 6px; margin-bottom: 16px; }
        .header h2 { margin: 0 0 4px 0; font-size: 16px; }
        .header small { color: #94A3B8; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #4F46E5; color: #FFFFFF; text-align: left; padding: 8px; font-size: 10px; text-transform: uppercase; }
        td { padding: 7px 8px; border-bottom: 1px solid #E2E8F0; }
        tr:nth-child(even) td { background: #F8FAFC; }
    </style>
</head>
<body>
    <div class="header">
        <h2>ELECTROCARE — {{ $title }}</h2>
        <small>Dicetak pada: {{ now()->format('d M Y, H:i') }}</small>
    </div>
    <table>
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" style="text-align:center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
