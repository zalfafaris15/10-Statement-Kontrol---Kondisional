<?php
// Mengambil input tahun dari formulir
$tahun = (int)$_POST['tahun'];

echo "<h1>Hasil Cek Tahun Kabisat</h1>";
echo "<p>Tahun yang dimasukkan: <b>{$tahun}</b></p>";

// Logika penentuan tahun kabisat
if (($tahun % 400 == 0) || (($tahun % 4 == 0) && ($tahun % 100 != 0))) {
    $status = "adalah Tahun Kabisat";
} else {
    $status = "bukan Tahun Kabisat";
}

echo "<h3>Kesimpulan:</h3>";
echo "<p>Tahun {$tahun} **{$status}**.</p>";

?>