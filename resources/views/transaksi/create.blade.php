<!DOCTYPE html>
<html>
<head>
<title>Tambah Transaksi</title>
<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    width: 350px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
}
input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    width: 100%;
    padding: 10px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
a {
    display: block;
    text-align: center;
    margin-top: 10px;
    text-decoration: none;
}
</style>
</head>
<body>

<div class="card">
<h2>Tambah Transaksi</h2>

@if($errors->any())
<div style="color:red; margin-bottom:10px;">
    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
</div>
@endif

<form action="{{ route('transaksi.store') }}" method="POST">
@csrf

<input type="date" name="tanggal" required>

<input type="text" name="keterangan" placeholder="Keterangan" required>

<input type="number" name="jumlah" placeholder="Jumlah" required>

<select name="jenis" required>
<option value="">-- Pilih Jenis --</option>
<option value="masuk">Pemasukan</option>
<option value="keluar">Pengeluaran</option>
</select>

<button type="submit">Simpan</button>
</form>

<a href="{{ route('transaksi.index') }}">← Kembali</a>
</div>

</body>
</html>