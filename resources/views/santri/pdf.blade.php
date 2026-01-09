<!DOCTYPE html>
<html>
<head>
    <title>Data Santri</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
    </style>
</head>
<body>
    <h2>Data Santri</h2>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($santris as $santri)
            <tr>
                <td>{{ $santri->nama }}</td>
                <td>{{ $santri->jenis_kelamin }}</td>
                <td>{{ $santri->alamat }}</td>
                <td>{{ $santri->tanggal_lahir }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>