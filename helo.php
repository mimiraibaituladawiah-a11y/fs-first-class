<?php
/*
Full Stack Web Develepment
Mimi Raibaitul Adawiah binti Shaharudin
*/

//This line prints a message to the browser
echo "Hello World!";

$nama = "mimi"; // string, atau teks
$umur = 19; // integer, atau nombor bulat
$berat = 40; // float, atau nombor perpuluhan
$isStudent = true; // boolean, atau benar / salah

#You can also include HTML tags inside echo
echo "<h1>Welcome to Full Stack Web Development Class</h1>";
echo "<br>";
echo "<h2> Selamat Datang $nama</h2>";

echo "<hr>";

echo $umur ."<br>";
echo $berat ."<br>";
echo $isStudent ."<br>";

echo "<hr>";
echo "Name $nama" ."<br>";
echo 'Name $nama';

define("SITE_URL","https://pkt.mypolycc.edu.my");

// Using constant
echo "<hr>";
echo 'Thank you for visiting - ' . SITE_URL;

//1. Define a constant (fixed value)
define("TAX_RATE", 0.06); // 6% Sales Tax

// 2. Declaring Variables (Can change)
$itemName = "Laptop";
$price = 2500; 

// 3. Calculation
$totalTax = $price * TAX_RATE;
$totalPrice = $price + $totalTax;

// 4. Output
echo "Item: " . $itemName . "<br>";
echo "Base Price: RM " . $price . "<br>";
echo "Total with Tax: RM " . $totalPrice;

?>
