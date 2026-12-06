<form action="proses_simpan.php" method="POST" enctype="multipart/form-data">

    Masukkan Kode:
    <input type="text" name="kode" required>

    <br><br>

    Masukkan Kompetensi:
    <input type="text" name="kompeten" required>

    <br><br>

    Masukkan NIS:
    <input type="text" name="nis" required>

    <br><br>

    Masukkan Nama:
    <input type="text" name="nama" required>

    <br><br>

    Tahun Angkatan:
    <input type="number" name="tahun_angkatan" required>

    <br><br>

    Pilih Foto:
    <input type="file" name="fileToUpload" accept="uploads/*" required>

    <br><br>

    <input type="submit" name="submit" value="Simpan">

</form>