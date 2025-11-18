<?php
// Mengambil input dari formulir
$golongan  = $_POST['golongan'];
$total_jam = (int)$_POST['jam_kerja'];
$batas_normal = 48;
$upah_lembur  = 3000;
$upah_per_jam = 0;

// 1. Menentukan Upah Normal per Jam berdasarkan Golongan
if ($golongan == "A") {
    $upah_per_jam = 4000;
} else if ($golongan == "B") {
    $upah_per_jam = 5000;
} else if ($golongan == "C") {
    $upah_per_jam = 6000;
} else if ($golongan == "D") {
    $upah_per_jam = 7500;
} 
// Catatan: Anda juga bisa menggunakan SWITCH untuk bagian ini (Lihat Soal 4)


// 2. Menghitung Gaji Normal dan Lembur
$jam_lembur = 0;
$gaji_normal = 0;
$gaji_lembur = 0;
$gaji_total  = 0;

if ($total_jam > $batas_normal) {
    // Ada Jam Lembur
    $jam_normal = $batas_normal;
    $jam_lembur = $total_jam - $batas_normal;
    
    $gaji_normal = $jam_normal * $upah_per_jam;
    $gaji_lembur = $jam_lembur * $upah_lembur;
    $gaji_total  = $gaji_normal + $gaji_lembur;
} else {
    // Tidak ada jam lembur
    $gaji_total = $total_jam * $upah_per_jam;
}

// 3. Menampilkan Hasil
echo "<h1>Hasil Perhitungan Upah</h1>";
echo "<p>Golongan Karyawan: **{$golongan}**</p>";
echo "<p>Upah Normal per Jam: **Rp " . number_format($upah_per_jam, 0, ',', '.') . ",-**</p>";
echo "<hr>";
echo "<p>Total Jam Kerja: {$total_jam} jam</p>";
if ($jam_lembur > 0) {
    echo "<p>Total Jam Lembur: {$jam_lembur} jam @ Rp 3.000,-</p>";
    echo "<p>Gaji Normal ({$jam_normal} jam): Rp " . number_format($gaji_normal, 0, ',', '.') . ",-</p>";
    echo "<p>Gaji Lembur ({$jam_lembur} jam): Rp " . number_format($gaji_lembur, 0, ',', '.') . ",-</p>";
}
echo "<hr>";
echo "<h2>Total Upah Diterima: **Rp " . number_format($gaji_total, 0, ',', '.') . ",-**</h2>";

?>