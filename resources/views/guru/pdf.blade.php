
<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
    </style>
</head>
<body>
    <h2>Data Guru</h2>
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
            @foreach($gurus as $guru)
            <tr>
                <td>{{ $guru->nama }}</td>
                <td>{{ $guru->jenis_kelamin }}</td>
                <td>{{ $guru->alamat }}</td>
                <td>{{ $guru->tanggal_lahir }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>