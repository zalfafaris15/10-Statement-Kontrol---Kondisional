<?php
// Mengambil input jam kerja dari formulir
$total_jam = (int)$_POST['jam_kerja'];
$batas_normal = 48;
$upah_normal = 2000;
$upah_lembur = 3000;

$gaji_total = 0;
$jam_normal = 0;
$jam_lembur = 0;

if ($total_jam > $batas_normal) {
    // Ada jam lembur
    $jam_normal = $batas_normal;
    $jam_lembur = $total_jam - $batas_normal;
    
    $gaji_normal = $jam_normal * $upah_normal;
    $gaji_lembur = $jam_lembur * $upah_lembur;
    $gaji_total  = $gaji_normal + $gaji_lembur;
} else {
    // Tidak ada jam lembur (atau kurang dari 48 jam)
    $jam_normal = $total_jam;
    $gaji_total = $jam_normal * $upah_normal;
}

echo "<h1>Hasil Perhitungan Upah</h1>";
echo "<p>Total Jam Kerja: **{$total_jam} jam**</p>";
echo "<hr>";
echo "<p>Jam Normal (<= 48 jam) : {$jam_normal} jam @ Rp 2.000,-</p>";
if ($jam_lembur > 0) {
    echo "<p>Jam Lembur (> 48 jam) : {$jam_lembur} jam @ Rp 3.000,-</p>";
}
echo "<hr>";
echo "<h2>Total Upah Diterima: **Rp " . number_format($gaji_total, 0, ',', '.') . ",-**</h2>";

?>