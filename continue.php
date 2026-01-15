<?php
// 10. CONTINUE
// Tampilkan angka 1 sampai 10, kecuali angka 5.
for ($n = 1; $n <= 10; $n++) {
    if ($n == 5) {
        continue;
    }
    echo $n . " ";
}
echo "<br>";
?>
