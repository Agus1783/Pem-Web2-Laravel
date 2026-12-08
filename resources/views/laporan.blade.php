<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan</title>
    <style>
        table {
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px 10px;
        }
        .nilai {
            text-align: right;
        }
    </style>
</head>
<body>
    <h1>Laporan Keuangan</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Bidang/Sub Bidang/Item</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bidangs as $bidang)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $bidang->bidang }}</b></td>
                    <td></td>
                </tr>
                @foreach ($bidang->subbidangs as $subbidang)
                    <tr>
                        <td></td>
                        <td style="padding-left: 25px;">{{ $loop->iteration }}. {{ $subbidang->subbidang }}</td>
                        <td></td>
                    </tr>
                    @foreach ($subbidang->items as $item)
                        <tr>
                            <td></td>
                            <td style="padding-left: 50px;">{{ $loop->iteration }}. {{ $item->item }}</td>
                            <td class="nilai">{{ number_format($item->nilai, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                @endforeach
            @endforeach
            <tr>
                <td></td>
                <td><b>Total</b></td>
                <td class="nilai"><b>{{ number_format($total, 0, ',', '.') }}</b></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
