<?php

echo "<h3>Koperasi PKT</h3> <br>";
$a = 5;
$b = 4;
$c = 2;
$d = 0.06;

$x = $a * $b; 
echo "<br>";
echo $x;

$x = $x - $c;
echo "<br>";
echo $x;

$sst = $x * $d;
echo "<br>";
echo $sst;

$x = $x + $sst;
echo "<br>";
echo $x;

echo "<br>";

echo "RM " . number_format($x,2);
?>