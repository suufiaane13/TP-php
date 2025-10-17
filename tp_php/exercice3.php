<?php
$nombre_photocopies = 35;

$montant = 0;

if ($nombre_photocopies <= 10) {
    $montant = $nombre_photocopies * 0.50;
} elseif ($nombre_photocopies <= 30) {
    $montant = 10 * 0.50 + ($nombre_photocopies - 10) * 1.50;
} else {
    $montant = 10 * 0.50 + 20 * 1.50 + ($nombre_photocopies - 30) * 1.00;
}

echo "Nombre de photocopies : " . $nombre_photocopies . "<br>";
echo "Montant à payer : " . $montant . " DH";
?>
