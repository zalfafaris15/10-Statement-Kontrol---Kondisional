<?php

// Mengambil nomor bulan saat ini (1 sampai 12)
$bulan_saat_ini = date("n"); 
// Mengambil tahun saat ini, diperlukan untuk cek tahun kabisat (Februari)
$tahun_saat_ini = date("Y"); 

$nama_bulan = "";
$jumlah_hari = 0;

// Logika Penentuan Jumlah Hari menggunakan SWITCH
switch ($bulan_saat_ini) {
    case 1:
        $nama_bulan = "Januari";
        $jumlah_hari = 31;
        break;
    case 2:
        $nama_bulan = "Februari";
        // Cek Tahun Kabisat
        if (($tahun_saat_ini % 400 == 0) || (($tahun_saat_ini % 4 == 0) && ($tahun_saat_ini % 100 != 0))) {
            $jumlah_hari = 29; // Tahun Kabisat
        } else {
            $jumlah_hari = 28; // Bukan Tahun Kabisat
        }
        break;
    case 3:
        $nama_bulan = "Maret";
        $jumlah_hari = 31;
        break;
    case 4:
        $nama_bulan = "April";
        $jumlah_hari = 30;
        break;
    case 5:
        $nama_bulan = "Mei";
        $jumlah_hari = 31;
        break;
    case 6:
        $nama_bulan = "Juni";
        $jumlah_hari = 30;
        break;
    case 7:
        $nama_bulan = "Juli";
        $jumlah_hari = 31;
        break;
    case 8:
        $nama_bulan = "Agustus";
        $jumlah_hari = 31;
        break;
    case 9:
        $nama_bulan = "September";
        $jumlah_hari = 30;
        break;
    case 10:
        $nama_bulan = "Oktober";
        $jumlah_hari = 31;
        break;
    case 11:
        $nama_bulan = "November";
        $jumlah_hari = 30;
        break;
    case 12:
        $nama_bulan = "Desember";
        $jumlah_hari = 31;
        break;
    default:
        $nama_bulan = "Tidak Dikenal";
        $jumlah_hari = 0;
        break;
}

echo "<h1>Jumlah Hari dalam Bulan Saat Ini</h1>";
echo "<p>Bulan saat ini adalah: **{$nama_bulan}** (Nomor {$bulan_saat_ini})</p>";
echo "<p>Tahun saat ini: **{$tahun_saat_ini}**</p>";
echo "<h2>Jumlah hari dalam bulan **{$nama_bulan}** adalah **{$jumlah_hari}** hari.</h2>";

?>