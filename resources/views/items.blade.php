<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
</head>
<body>

    <h1>Data Barang</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>Nama Barang</th>
            <th>Stok</th>
        </tr>

        @foreach($items as $item)
        <tr>
            <td>{{ $item['nama'] }}</td>
            <td>{{ $item['stok'] }}</td>
        </tr>
        @endforeach
    </table>

    <br>

    <a href="/dashboard">Kembali ke Dashboard</a>

</body>
</html>