<?php
$name='joshua' ;
$age='50' ;

echo 'my name is <strong>' .$name.'<strong/> <br>' ;
echo 'i am <strong>'.$age.'<strong/> years old <br>';

$x = 'H';
var_dump($x);
   
$x = true;
var_dump($x);

$x = 10.365;
var_dump($x);


$cars=['hello','hi','good'];
print_r($cars);

$Names = ['joshua','wisdom'];
echo $Names[0];

function greet($name,$age){
    echo 'my name is '.$name. 'i am '. $age  ;
}
greet('joshua',20);
?>