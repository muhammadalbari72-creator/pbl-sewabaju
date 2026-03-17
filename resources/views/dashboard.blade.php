<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

    <h1>Dashboard</h1>
    <p>Selamat datang, <b>{{ $user }}</b></p>

    <hr>

    <h3>Statistik</h3>

    <div style="border:1px solid black; padding:10px; width:200px;">
        <p>Total Barang</p>
        <h2>{{ $totalBarang }}</h2>
    </div>

    <div style="border:1px solid black; padding:10px; width:200px;">
        <p>Barang Masuk</p>
        <h2>{{ $barangMasuk }}</h2>
    </div>

    <div style="border:1px solid black; padding:10px; width:200px;">
        <p>Barang Keluar</p>
        <h2>{{ $barangKeluar }}</h2>
    </div>

    <br>

    <a href="/items">Lihat Data Barang</a>

</body>
</html>