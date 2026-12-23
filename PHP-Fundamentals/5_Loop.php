<?php
// Write Function Content Here

// Needed Output
// echo greeting("Osama", "Male"); // Hello Mr Osama
// echo greeting("Eman", "Female"); // Hello Miss Eman
// echo greeting("Sameh"); // Hello Sameh
 
function say_hello ( $name , $type = ""  ) {
  if (!empty($name) && !empty($type)) { 
    if( $type === "Male"){
        echo " Hello Mr $name <br>";
        } else if ( $type === "Female" ){ 
            echo "Hello Miss $name  <br> ";
            }
             } else{ 
                echo " Hello $name  <br> ";}
 
}
echo say_hello("Osama", "Male" ); // Hello Mr Osama
echo say_hello("Eman", "Female"); // Hello Miss Eman
echo say_hello("Sameh"); // Hello Sameh

// Write Function Content Here

// Needed Output

function  get_arguments1 (...$all1){
foreach ( $all1 as $arg  ){
    echo $arg ." " ;
}
}

 get_arguments1("Hello", "Elzero", "Web", "School"); // Hello Elzero Web School
 echo '<br>';
 get_arguments1("I", "Love", "PHP"); // I Love PHP
 echo '<br>';



function  get_arguments2 (...$all2){
    return $all2 ;
}

$aa = get_arguments2("Hello", "Elzero", "Web", "School"); // Hello Elzero Web School
echo implode( " " , $aa); //  الي نص بينه مسافات array بتقوله حول ال (implode) هنا ال
echo '<br>';
$bb = get_arguments2("I", "Love", "PHP"); // I Love PHP
echo implode( " " , $bb); 

echo '<br>';


 function  get_arguments3 (...$all3){
$aa1 = implode(" ", $all3); 
 return $aa1;

}
 get_arguments3("Hello", "Elzero", "Web", "School"); // Hello Elzero Web School
 echo '<br>';
 get_arguments3("I", "Love", "PHP"); // I Love PHP
 echo '<br>';


 function sum_all (...$num ) {
     $calc = 0 ;
   foreach ( $num as $sum ) { 
       if ($sum == 5 ){
           continue;
       } 
           if( $sum == 10)
            { $sum = 20; }
           $calc += $sum;
           } 
             echo $calc ;
 }

 sum_all(10, 12, 5, 6, 6, 10); // 64
  echo '<br>';
  sum_all(5, 10, 5, 10); // 40
  
  echo '<br>';

function multiply ( ...$aa2  ) {
    $ss = 1;
    foreach ($aa2 as $nums ) { 
        if (is_string($nums)){
            continue;
        }
        $ss *= (int)$nums ;
    }
    echo $ss . '<br>';
}
echo multiply(10, 20); // 200
echo multiply("A", 10, 30); // 300
echo multiply(100.5, 10, "B"); // 1000

function check_status($a, $b, $c) {
  if ( is_string($a) && is_numeric($b) && is_bool($c)){
    if ($c == true ){
        echo "Hello $a , Your Age Is $b , You Are Available For Hire <br> ";
    } else {echo "Hello $a , Your Age Is $b , You Are Not Available For Hire <br> "; }
  } elseif ( is_numeric($a) &&  is_string($b) && is_bool($c) && $c == true ) {
     echo "Hello $b , Your Age Is $a , You Are Available For Hire<br> ";
  } elseif (is_bool($a) &&  is_numeric($b) &&  is_string($c)&& $a == true) {
     echo "Hello $c , Your Age Is $b , You Are Available For Hire<br> ";
  }
   elseif (is_bool($a) && is_string($b)  && is_numeric($c) && $a == false) {
     echo "Hello $b , Your Age Is $c , You Are Not Available For Hire <br>";
  }
}

// Needed Output
echo check_status("Osama", 38, true); // "Hello Osama, Your Age Is 38, You Are Available For Hire"
echo check_status(38, "Osama", true); // "Hello Osama, Your Age Is 38, You Are Available For Hire"
echo check_status(true, 38, "Osama"); // "Hello Osama, Your Age Is 38, You Are Available For Hire"
echo check_status(false, "Osama", 38); // "Hello Osama, Your Age Is 38, You Are Not Available For Hire"


 echo '<br>';


function check_statu($a, $b, $c) {
  $names = $age = $status = "";
  foreach (func_get_args() as $args ) {
    if( is_string($args)){$names = $args; }
    if( is_numeric($args)){$age = $args; }
    if( is_bool($args)){$status = $args; }
    $available = $status ? "Available For Hire" : "Not Available For Hire"; 
    }
    echo "Hello $names , Your Age Is $age, You Are $available <br> ";
}

// Needed Output
 check_statu("Osama", 38, true); // "Hello Osama, Your Age Is 38, You Are Available For Hire"
 check_statu(38, "Osama", true); // "Hello Osama, Your Age Is 38, You Are Available For Hire"
 check_statu(true, 38, "Osama"); // "Hello Osama, Your Age Is 38, You Are Available For Hire"
 check_statu(false, "Osama", 38); // "Hello Osama, Your Age Is 38, You Are Not Available For Hire"


 echo '<br>';


 function calculate( float $num_one, float $num_two) {
  return $num_one + $num_two;
}

echo calculate(20, 10); // 30
 echo '<br>';
 echo gettype(calculate(20, 10)); // Double
 
 echo '<br>';
 
 $message = "Hello";
 
 function Hello ($nam) {
 echo "hello $nam";
 }
     
 echo Hello("Osama"); // Hello Osama
      
 echo '<br>';
     
 $message = "Hello";
     
 $message = function ($nam) {
    global $message ; // " من بره $message  عشان نجيب ال "
     return $message . " " . $nam;
     };
     echo Hello("Osama"); // Hello Osama
        
        
 echo '<br>';

 $say = function (){
    return "hello";
    };
    echo $say ();
             
 echo '<br>';
          
 $say = fn () => "hello";
             
    echo $say ();


