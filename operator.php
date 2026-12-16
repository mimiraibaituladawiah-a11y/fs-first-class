<?php
echo "<h3>Arithmetic Operators</h3>";
$a = 15;
$b = 4;

$x = $a + $b; // Addition = 19
echo "<br>";
echo $x;

$x = $a - $b; // Subtraction = 11
echo "<br>";
echo $x;

$x = $a / $b; // Division = 3.75
echo "<br>";
echo $x;

$x = $a * $b; // Multiplication = 6
echo "<br>";
echo $x;

$x = $a % $b; // Modulus (Reminder) = 3
echo "<br>";
echo $x;

$x = $a ** $b; // Exponentiation = 50,625
echo "<br>";
echo $x;

echo "<hr>";
echo "<h3>Assignment Operators</h3>";

// Using Shorthand Assignment Operators
$x = 15; // Assigns the value 15
echo $x . "<br>";

$x += 15; // Addition assignment (x = x + 15)
echo $x . "<br>";

$x -= 15; // Subtraction assignment (x = x - 15)
echo $x . "<br>";

$x *= 15; // Multiplication assignment (x = x * / 15)
echo $x . "<br>";

$x /= 15; // Division assignment (x = x / 15)
echo $x . "<br>";

$x %= 15; // Modulus assignment (x = x % 15)
echo $x . "<br>";

echo "<hr>";
echo "<h3>Equal VS Identical Operator</h3>";

$umur = 12;
$age = 12;

if ($umur === $age){
    echo "True";
} else {
    echo "False";
}

echo "<hr>";
echo "<h3>Logical Operator</h3>";
$age = 20;
$hasLicense = true;

// Comparison: ($age >= 18)
// Logical: &&

if ($age >=18 && $hasLicense == true){
    echo "You are allowed to drive.";
} else {
    echo "You are not allowed to drive";
}

echo "<hr>";
echo "<h3>Conditional Statement</h3>";

$language = "my";
$name = "Mimi";

if ($language == 'en'){
    echo "Hi, Good Morning " .$name; 
} elseif ($language == "my") {
    echo "Hai, Selamat Pagi " .$name;
} else {
    echo "Unknown Language";
}


echo "<hr>";
echo "<h3>Ternary Operator</h3>";

$status = ($age >= 18) ? "Eligble" : "Not Eligible";
echo "Voting Status: " . $status;
?>