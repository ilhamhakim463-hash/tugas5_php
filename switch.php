<?php
// 8. SWITCH
// Tampilkan nama hari berdasarkan angka: 1 = Senin, 2 = Selasa, 3 = Rabu
$hari = 2; // Contoh angka
switch ($hari) {
    case 1:
        echo "Senin<br>";
        break;
    case 2:
        echo "Selasa<br>";
        break;
    case 3:
        echo "Rabu<br>";
        break;
    default:
        echo "Hari tidak valid<br>";
}
?>
