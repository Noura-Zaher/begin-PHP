<?php

$name="noura";
var_dump(value:$name);
echo "<br>";

$Num=6;
var_dump(value:$Num); 

echo"Welcome $name";
echo "<br>";

//dataTypes
//string ,double , int ,float

//gettype
echo gettype(value:$name);
echo "<br>";

//int
$age=20;
echo var_dump(value:$age);
echo "<br>";

//boolean(t,f)

$is_admin=true;
echo gettype($is_admin);
echo "<br>";

//array
//define:
$arr=array("ali",30,true);
echo gettype(value:$arr);
echo "<br>";
//OR:
$array=["ali",30,true];
echo gettype(value:$array);
echo "<br>";

$age="30";
$age = $age + 10;
echo gettype(value:$age);
echo "<br>";

//Type Jugging ==>بتحول القيمة علي طول
// "30"string => + String => String
//"30" String => + 20 int => int

$Age="30C";
$Age = $Age + 10;
echo gettype(value:$age);
echo "<br>";

//error
// $Age="C30";
// $Age = $Age + 10;
//$Age=(int)$Age; ==> 0 (int)
// echo gettype(value:$age);

//type casting ==>انا اللي بحوله
//$age="30" =>> (int)$age => int

$Num="30"; //string
$Num=(int)$Num; //int

$Num=$Num+10;
echo gettype(value:$Num);
echo "<br>";

//Operators

//php arithmetic

$X= 10;
$Y =4;
echo $X + $Y;
echo "<br>";

//php Assigment operators

$x=5;
$y=7;

$x+=7;

//php comparison
$x=5;
$y="5";

var_dump(value:$x==$y); //true  == --> يساوا بعض في القيمة 
echo "<br>";

var_dump(value:$x===$y); //false (identical) === --->يساوا بعض في القيمة والنوع
echo "<br>";
echo "<hr>";

$a=10;
$b=2;

$c=$a++ + --$b; // 10 + 1 = 11 
echo "$c","<hr>";
//a = 11 , b = 1
$c= ++$a + --$b; // 12 + 0 =12
echo "$c","<hr>";
// a = 12 , b = 0

$c= $a++ - ++$b; //12 - 1 = 11
echo "$c","<hr>";
// a = 13  , b = 1

$c=--$a + --$b; //12 + 0 =12
echo "$c","<hr>";


//php string operators
$text1="Hello";
$text2="World";

echo $text1.$text2;
echo "<hr>"; 
?> 

