<?php

function greetStudent($name)
{
    echo "Hello $name, welcome to Full Stack class!<br>";
}

function greetStudentClass($name, $class){
    echo "Hello $name, from class $class <br>";
}
$studentName = ["Ali", "Abu", "Ahmad", "Leo", "Aminah"];

foreach ($studentName as $namaPelajar){
    greetStudent($namaPelajar);
    echo "<hr>";
}

greetStudentClass("Mimi", "DIT4D");

echo "<h2>Return Value</h2>";
function calculateTotal($price, $quantity) {
$total = $price * $quantity;
return $total;
}

$bill = calculateTotal(10, 5);
echo "Total Bill: RM " . $bill;

echo "<h2>Try it</h2>";
function checkBMI($weight, $height){
    $BMI = $weight / ($height * $height);
    return $BMI;
}
$BMI = checkBMI(40, 1.65);
echo "BMI :" . number_format($BMI, 2);

echo "<h2>Try it bmi desc</h2>";
function bmiDesc($bmi){
    if ($bmi < 18.5){
        return "Kuran berat badan (Underweight)"; 
    } elseif ($bmi >= 18.5 && $bmi <= 22.9){
        return "Beret badan normal / Ideal";
    } elseif ($bmi >= 23.0 && $bmi <= 27.4){
        return "Berlebihan berat badan (Oveweight)";
    } else {
        return "Obesiti (Obese)";
    }
}

$myBMI = checkBMI(60, 1.7); 
echo "Your BMI is : " . number_format($myBMI, 2);
echo "<br> Your BMI status is : " . bmiDesc($myBMI);

echo "<hr>";
echo "<h2>Built in function</h2>";

echo "Strlen <br>";
$password = " PASSWORD ";

$checkPassword = strlen($password);
$cleanPassword = trim($password);

echo $checkPassword;

if ($checkPassword >= 8){
    echo "<br>Pendaftaran Dibenarkan";
} else {
    echo "<br>Password kurang dari 8 karakter";
}
echo "<br>";
echo strtolower($password);

?>