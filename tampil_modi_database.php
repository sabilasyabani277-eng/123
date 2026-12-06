<table border="1">
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Kompetensi</th>
    <th>NIS</th>
    <th>Nama</th>
    <th>Tahun Angkatan</th>
    <th>File Foto</th>
    <th>Modify</th>
</tr>

<?php
$conn = mysqli_connect("localhost", "root", "", "ujian_sabila");

$database = "select * FROM nama_kelas";

if ($datres = mysqli_query($conn, $database)) {
    if (mysqli_num_rows($datres) > 0) {
        while ($datarr = mysqli_fetch_array($datres)) {
            $foto = !empty($datarr[6]) ? basename($datarr[6]) : "";

            echo "<tr>
                <td>" . $datarr[0] . "</td>
                <td>" . $datarr[1] . "</td>
                <td>" . $datarr[2] . "</td>
                <td>" . $datarr[3] . "</td>
                <td>" . $datarr[4] . "</td>
                <td>" . $datarr[5] . "</td>
                <td>" . ($foto !== "" ? "<img src='new/" . rawurlencode($foto) . "' width='100'>" : "") . "</td>
                <td><a href='delete.php?pilno=" . $datarr[0] . "'>delete</a></td>
            </tr>";
        }
    } else {
        echo "data baris kosong";
    }
} else {
    echo "data base dan conection error";
}
?>

</table>