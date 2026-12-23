<?php 
$num_one = -1;
$num_two = 2.5;

$let_one = "o";
$let_two = "z";

$str = "El%er0";

$str[2] = $let_two;
$str[-1] = $let_one;

echo $str."<br>";

$a = ["%"=>$let_two, "0" => $let_one ];
echo strtr ( $str , $a );

echo "<br>";

$str2 = "Orezle";
echo ucfirst( strrev(lcfirst($str2)));

echo "<br>";

$str3 = 'aAa';
$num = 3;
$char = "_";

echo chunk_split ( str_repeat (strtolower($str3),$num),$num, $char);

echo "<br>";

$str4 = "<div><b> Elzero </b></div>";

echo strip_tags($str4,"<b>") ;

echo "<br>";

$str5 = "Elzero Web School";
$e = "e";
$o = "o";
$four = 4; 

var_dump(substr_count($str5, $e,$four));
echo "<br>";
var_dump(substr_count($str5, $o,5,10));
echo "<br>";
echo substr_count($str5, $e,$four);
echo "<br>";
echo substr_count($str5, $o,5,10) ;

echo "<br>";

$chars = ["E","l","z","e","r","o"];
echo implode ("" , $chars );

echo "<br>";

$chars2 = ["E",1,2,"l","z","e","r","o"];

$a2 = array_filter($chars2, fn($c) => is_string($c));
echo implode ("" , $a2);
?>



