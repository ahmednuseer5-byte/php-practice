<?php 
// Replace ? With Arithmetic Operators
echo 10 + 20 * 15 % 3 * 190 - 10 % 400; // 0
echo '<br>';
$a =  "10";
echo gettype (+$a);
echo '<br>';
echo gettype (-$a);
echo '<br>';
echo gettype ((int) ($a));
echo '<br>';
echo gettype (intval ($a));
settype ($a , "int");
echo '<br>';
echo gettype ($a);
echo '<br>';
$a = 10;
$b = 20;
$x = ($a-$b) /10;
echo $x;
echo '<br>';
echo gettype($x);
echo '<br>';
$a = 10;
$b = 20;
$c = 15;
var_dump($a != $b); // True
echo '<br>';
var_dump($c > $a); // True
echo '<br>';
var_dump($a < $b); // True
echo '<br>';
var_dump($a <> $b); // True
echo '<br>';
var_dump($a <= $c); // True
echo '<br>';
var_dump($a !== $c); // True
echo '<br>';
var_dump(gettype($a) == gettype($b)); // True
echo '<br>';
var_dump(gettype($a) === gettype($b)); // True
echo '<br>';
var_dump(gettype((float) $a) !== gettype($b)); // True
echo '<br>';
$points = 10;
$points ++;
$points ++;
$points ++;
echo $points; // 13
$points --;
$points --;
$points --;
$points --;
$points --;
echo '<br>';
echo $points; // 8;
echo '<br>';
$a = "Elzero ";
$b = "Web ";
$c = "School";
$d = $a ." ". $b . " " . $c ;
echo $d; 
echo '<br>';
$d = "$a  $b  $c" ;
echo $d; 
echo '<br>';
$d = "{$a}  {$b}  {$c}" ;
echo $d; 
echo '<br>';
$d = $a  ;
$d .= $b  ;
$d .= $c ;  
echo $d; 
echo '<br>';
$a = 10;
$b = 20;
echo ($a + $b) * $a +( $b + $a) * $a * $a; // 10000
echo '<br>';
// Code 1
$a = $b;

// Code 2
$f = @file("Not.txt") or die ("jgjgjgj");
echo '<pre>';
print_r ($f);
echo '</pre>';
echo '<br>';
(@include("index1.php")) or ( die ("jgjgjgj")) ; 
// Code 3
// Needed Output
// // Needed Ouput
// 10
// "integer"
// 10
// "integer"
// 10
// "integer"

// // For The People Who Love Searching
// 10
// "integer"
// 10
// "integer"













?>