<?php
// 3. IF – ELSEIF – ELSE
// Tentukan grade nilai: ≥ 85 : A, ≥ 75 : B, ≥ 65 : C, < 65 : D
$nilai = 90; // Contoh nilai siswa
if ($nilai >= 85) {
    echo "Grade: A<br>";
} elseif ($nilai >= 75) {
    echo "Grade: B<br>";
} elseif ($nilai >= 65) {
    echo "Grade: C<br>";
} else {
    echo "Grade: D<br>";
}
?>
