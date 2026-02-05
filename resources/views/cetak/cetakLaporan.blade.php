<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar SPPD</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h3 {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .pegawai div {
            margin-bottom: 2px;
        }
    </style>
</head>
<body>

<h3>DAFTAR SURAT PERJALANAN DINAS (SPPD)</h3>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="10%">No Surat</th>
            <th width="25%">Acara</th>
            <th width="35%">Yang Diperintah</th>
            <th width="15%">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($sppd as $no => $item)
        <tr>
            <td class="text-center">{{ $no + 1 }}</td>
            <td class="text-center">{{ $item->no_surat }}</td>
            <td>{{ $item->acara }}</td>
            <td class="pegawai">
                @foreach ($item->user as $index => $user)
                    <div>{{ $index + 1 }}. {{ $user->nama }}</div>
                @endforeach
            </td>
            <td class="text-center">{{ $item->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
