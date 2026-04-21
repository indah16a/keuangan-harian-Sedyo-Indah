<!DOCTYPE html>
<html>
<head>
<title>Keuangan Harian</title>
<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    padding: 20px;
}
.container {
    max-width: 800px;
    margin: auto;
}
.card {
    background: white;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.saldo {
    font-size: 20px;
    font-weight: bold;
    text-align: center;
}
.btn {
    display: inline-block;
    background: blue;
    color: white;
    padding: 10px;
    border-radius: 5px;
    text-decoration: none;
    margin-bottom: 10px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}
th {
    background: #f1f1f1;
}
.masuk {
    color: green;
    font-weight: bold;
}
.keluar {
    color: red;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="container">

<h2>Catatan Keuangan</h2>

@if(($saldo ?? 0) < 0)
    <div class="card saldo" style="color: red;">
@else
    <div class="card saldo" style="color: green;">
@endif

    Saldo: Rp {{ number_format($saldo ?? 0, 0, ',', '.') }}

</div>

<a href="{{ route('transaksi.create') }}" class="btn">+ Tambah</a>

<div class="card">
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Jenis</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $i => $t)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $t->tanggal }}</td>
            <td>{{ $t->keterangan }}</td>
            <td>{{ ucfirst($t->jenis) }}</td>
            <td>
                @if($t->jenis == 'masuk')
                    <span class="masuk">+ Rp{{ number_format($t->jumlah, 0, ',', '.') }}</span>
                @else
                    <span class="keluar">- Rp{{ number_format($t->jumlah, 0, ',', '.') }}</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center;">Belum ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

</div>

</body>
</html>