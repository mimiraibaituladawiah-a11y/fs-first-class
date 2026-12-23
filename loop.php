<?php

echo "<hr>" . "<h2>For Loop</h2>";
for ($x =1; $x <= 10; $x += 2){
    echo "Even number: $x <br>";
}

echo "<hr>" . "<h2>While Loop</h2>";
$i = 1;
while ($i <= 5){
    echo "The number is: $i <br>";
    $i++;
}

echo "<hr>" . "<h2> Do While Loop</h2>";
$b = 1;
do {
    echo "The number is: $b <br>";
    $b++;
} while ($b <= 5);

echo "<hr>" . "<h2>Foreach Loop</h2>";
$students = ["Abu", "Raj", "Nilam"];

foreach ($students as $name){
    echo "Student Name: $name <br>";
}

echo "<hr>" . "<h2>Try it</h2>";
for ($i = 1; $i <= 12; $x++){
    $result = $i * 5;
    echo "$i x 5 = $result <br>";
}
?>