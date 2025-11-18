<?php
$angkaBln = date("n");
switch ($angkaBln)
{
    case 1 : $namaBln = "Januari";
             break;
    case 2 : $namaBln = "Pebruari";
             break;
    case 3 : $namaBln = "Maret";
             break;
    case 4 : $namaBln = "April";
             break;
    case 5 : $namaBln = "Mei";
             break;
    case 6 : $namaBln = "Juni";
             break;
break; // Baris 16 (dari gambar sebelumnya, seharusnya di akhir case 6)
    case 7 : $namaBln = "Juli";
             break;
    case 8 : $namaBln = "Agustus";
             break;
    case 9 : $namaBln = "September";
             break;
    case 10: $namaBln = "Oktober";
             break;
    case 11: $namaBln = "November";
             break;
    case 12: $namaBln = "Desember";
             break;
} // <-- Kurung kurawal penutup untuk blok switch (Baris 29)
echo "Nama bulan sekarang adalah : ".$namaBln;
?>