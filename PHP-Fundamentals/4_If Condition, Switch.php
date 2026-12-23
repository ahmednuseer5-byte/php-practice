<?php
$a = 100;
$b = 200;
$c = 100;
if ( $b > $a && $a = $c && $a + $c = $b  ) :
    echo'yes';
endif;
echo "<br>";

/*
  Check That:
  Variable "b" Larger Than Variable "a"
  Variable "a" Identical To Variable "c"
  Variable "a" Plus Variable "c" Identical To Variable "b"
  "Yes"
  // Test Case 2
$a = 200;
$b = 100;
$c = 300;

// A Is Larger Than B
*/
switch ( $a = 100 and $b = 200 and $c = 300) : 
    case $a > $b ;
    echo "A is than biger B" ;
    break;
    case $a > $c ;
    echo "A is than biger C" ;
    break;
    default;
    echo "A is't than biger B or C" ; 
    endswitch ;
echo "<br>";
switch ($a = 200 and $b = 100 and $c = 300 ) : 
    case $a > $b ;
    echo "A is than biger B" ;
    break;
    case $a > $c ;
    echo "A is than biger C" ;
    break;
    default;
    echo "A is't than biger B or C" ; 
    endswitch ;
echo "<br>";
switch ( $a = 200 and $b = 200 and $c = 100) : 
    case ($a > $b) ;
    echo "A is than biger B" ;
    break;
    case ($a > $c) ;
    echo "A is than biger C" ;
    break;
    default;
    echo "A is't than biger B or C" ; 
    endswitch ;
echo "<br>";


echo '<br>';

$a = 30;
$b = 20;
$c = 10;
if ($a + $b === $c) {

  echo "A + B = C";

} elseif ($a + $c === $b) {

  echo "A + C = B";

} elseif ($b + $c === $a) {

  echo "B + C = A";

} else {

  echo "The End";

}
echo '<br>';

$gread = ($a + $b === $c) ? "A + B = C" : 
(($a + $c === $b) ? "A + C = B"  : 
(($b + $c === $a) ? "B + C = A" : ("The End"))) ;
echo $gread ;

echo '<br>';
echo '<br>';

$name = "Osama";
$age = 40;
$country = "Egypt";


if ($age > 18) {
  echo "The Age Is Good To Go<br>";
  if (gettype($name) === "string") {
    echo "The Name Is Good To Go<br>";
    if ($country === "Egypt") {
      echo "The Country Is Good To Go<br>";
    }
  }
}
echo '<br>';
$sa = (($age > 18) ? "The Age Is Good To Go<br>" : " ") .
 ((gettype($name) === "string") ? "The Name Is Good To Go<br>" : " ") .
 (($country === "Egypt") ? "The Country Is Good To Go<br>" : "not good" ) ;
 echo $sa;
echo '<br>';

switch ( $genre = "Hack And Slash") :
    case $genre === "RPG" ;
     echo "I Recommend Ys Games";
      break;

    case $genre === "Hack And Slash" ;
     echo "I Recommend Castlevania Games";
      break;
      
    case $genre === "FPS" ;
     echo "I Recommend Uncharted Games";
      break;
      
    case $genre === "Platform" ;
     echo "I Recommend Megaman Games";
      break;
      
    case $genre === "Puzzle" ;
     echo "I Recommend Megaman Games";
      break;
      
    default ;
     echo "I Recommend Shadow Of Mordor And Shadow Of War";
endswitch;

echo '<br>';


$genre = "Hack And Slash";

if ($genre === "RPG") {

  echo "I Recommend Ys Games";

} elseif ($genre === "Hack And Slash") {

  echo "I Recommend Castlevania Games";

} elseif ($genre === "FPS") {

  echo "I Recommend Uncharted Games";

} elseif ($genre === "Platform") {

  echo "I Recommend Megaman Games";

} elseif ($genre === "Puzzle") {

  echo "I Recommend Megaman Games";

} else {

  echo "I Recommend Shadow Of Mordor And Shadow Of War";

}
echo '<br>';

$aa = 23;
$bb = 5;
$op = "/";
$ss = ["+", "-", "*", "/"];

if (in_array($op,$ss) ) :
    if ($op === "+") :
        echo $aa + $bb ;
        elseif ($op === "-"):
             echo $aa - $bb ;
        elseif ($op === "*"):
             echo $aa * $bb ;
        elseif ($op === "/"):
             echo intdiv ($aa , $bb). "\n";
             echo '<br>';
             echo $aa % $bb ;
        endif;
   else :
             echo "Anything Else" ;
   endif; 

   echo '<br>';

   $day = "Wed";

if ($day === "Sat" || $day === "Sun" || $day ===  "Mon" ) :
        echo "We Are Open All The Day";
    elseif ($day === "Tue" || $day === "Wed" ): 
        echo "We Are Open From 08:12";
    elseif ($day === "Thu" || $day === "Fri" ):
        echo "We Are Closed";
    else :
        echo "Unknown Day";
endif;

echo '<br>';


switch($day) {
  case "Sat":
  case "Sun":
  case "Mon":
    echo "We Are Open All The Day";
    break;
  case "Tue":
  case "Wed":
    echo "We Are Open From 08:12";
    break;
  case "Thu":
  case "Fri":
    echo "We Are Closed";
    break;
  default:
    echo "Unknown Day";
}









// Needed Output
// "The Age Is Good To Go"
// "The Name Is Good To Go"
// "The Country Is Good To Go"


?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
  <input type="text" name="user">
  <input type="submit" value="Send">
</form>
</body>
</html>
<?php 
$admins = ["Osama", "Ahmed", "Sayed"];
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset( $_POST ['user'])) { 

     if ( in_array( $_POST ['user'] , $admins) ) {
    
     echo "This Username " . $_POST ['user'] . " Is Admin";
    
     } else {
     echo "The Request Method Is Post And Username Is" . " " . $_POST ['user'] ;
     
     }
}
$index = 10;

while ($index >= 1 ):
  echo "$index <br>";
  $index --;
endwhile;
echo '<br>';

$index = 0;
while ($index <= 20 ):
  $index += 2;
  echo "$index <br>";
endwhile;

echo '<br>';

$index = 0;
do  { $index += 2; 
  echo "$index <br>";
} while ($index <= 20);

echo '<br>';

for ( $index = 0 ; $index <= 20 ;  $index += 2  ) 
{ echo "$index <br>";}

echo '<br>';

$num =2;
while ($num  < 520) {
  echo $num -1 . '<br>'; 
  $num = $num *2 +1 ;  
  }
  
  echo '<br>';

$start = 10;
$end = 0;
$stop = 3;

while ($start >= 3){
  if ( $start < 10 ){ 
    echo "0$start" . '<br>';
   
  } else echo $start . '<br>';
  $start --;
}
 
echo '<br>';

for ( $start = 10; $start >= 3;  $start -- ){
  if ( $start < 10 ){ 
    echo "0$start" . '<br>';
   
  } else echo $start . '<br>';
}

echo '<br>';

$start = 0;
$mix = [1, 2, 3, "A", "B", "C", 4];

foreach ( $mix as $ddd ) {
  if (is_numeric($ddd) && $ddd != "1" ){
  echo $ddd . '<br>';
  } 
}
echo '<br>';

$money = ["Ahmed" => 100, "Sayed" => 150, "Osama" => 100, "Maher" => 250];

foreach ($money as $key => $value){
  echo "The Name Is $key And I Need $value Pound From Him". '<br>';
}

// Output
// "The Name Is Ahmed And I Need 100 Pound From Him"
// "The Name Is Sayed And I Need 150 Pound From Him"
// "The Name Is Osama And I Need 100 Pound From Him"
// "The Name Is Maher And I Need 250 Pound From Him"
echo '<br>';

$mix = [1, 2, 3, "A", "B", "C", 4];
$printed_count = 0;
$ignored_count = 0;
foreach ( $mix as $ddd ) {
  if (is_numeric($ddd) ){
  echo $ddd . '<br>';
  $printed_count ++;
  } else {$ignored_count ++;}
}
echo '<br>';
echo $printed_count .'<br>';
echo $ignored_count .'<br>';

echo '<br>';
$nums = [1, 13, 12, 20, 51, 17, 30];

$vv = array_filter ($nums , fn($nm) => $nm % 2 === 0);
$xx = array_map( fn($nm) => $nm / 2 , $vv );
// print_r($xx);
foreach($xx as $nm ){
  echo $nm . '<br>';
}
echo '<br>';

$nn = ["Ahmed", "Sayed", "Osama", "Mahmoud", "Gamal"];

foreach($nn as $zz){
  if( $zz == "Osama" || $zz == "Ahmed" ){
    echo $zz  . '<br>' ;
  }
}

echo '<br>';
$nums = [2, 4, 5, 6, 10];
$r = array_reverse($nums);
$i = 0;
foreach( $nums as $mm  ){
  $p = $r[$i];
  $sum = $mm +  $p  ;
  echo   "$mm +  $p  =  $sum<br>";
  $i++;
}




?>

 