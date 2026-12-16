<?php
echo "<hr>";
echo "<h3>Voting System</h3>";


$citizen = "Malaysia";
$age1 = 19;
$name = "Minah";

if ($citizen == 'Malaysia' && $age1 >= 18){
    echo $name ." Eligble to vote";
} else {
    echo $name  ." Not eligble";
}
?>