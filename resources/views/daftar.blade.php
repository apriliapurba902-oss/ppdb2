<!DOCTYPE html>
<html>
<head>
    <title>PPDB</title>
</head>
<body>

<h2>Form Pendaftaran Siswa</h2>

<form action="/daftar" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="nama" placeholder="Nama"><br><br>
    <input type="text" name="nisn" placeholder="NISN"><br><br>
    <input type="date" name="tanggal_lahir"><br><br>
    <textarea name="alamat" placeholder="Alamat"></textarea><br><br>
    <input type="text" name="no_hp" placeholder="No HP"><br><br>
    <input type="text" name="asal_sekolah" placeholder="Asal Sekolah"><br><br>

    <p>Upload Dokumen:</p>
    Akta: <input type="file" name="akta"><br>
    KK: <input type="file" name="kk"><br>
    KTP Ortu: <input type="file" name="ktp_ortu"><br>
    Domisili: <input type="file" name="domisili"><br>
    Ijazah: <input type="file" name="ijazah"><br>
    Foto: <input type="file" name="foto"><br><br>

    <button type="submit">Daftar</button>
</form>

</body>
</html>