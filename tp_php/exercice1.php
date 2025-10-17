<?php
$a = 2;
$b = 5;

echo "Avant échange :<br>";
echo "a = " . $a . "<br>";
echo "b = " . $b . "<br><br>";

// ---------------------
$temp = $a;
$a = $b;
$b = $temp;

echo "Après échange :<br>";
echo "a = " . $a . "<br>";
echo "b = " . $b;
?>
