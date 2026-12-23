<?php

echo 'hi'; 
echo '<br>';
// echo 'Prevent Me From Runing Please';
# echo 'Prevent Me From Runing Please';
/*echo 'Prevent Me From Runing Please';*/
/*
My Application
Version 1.0
Created By Elzero 
*/
echo (integer) 15.2 + (int) 14.7 + (integer) (10.5 + 10.5); // 50
echo '<br>';
echo gettype ((int) (15.2 + 14.7 + (10.5 + 10.5) )); // Integer
echo '<br>';
/*
دول تلت طرق لمعرفة نوع المحتوي
echo gettype (100);
echo '<br>';
echo var_dump (100);
echo '<br>';
echo get_debug_type (100);
*/
echo  "Hello \"Elzero\" \\\\ \"We Love\" \"\$PHP\";"; ;
echo '<br>';
echo nl2br  ('We 
Love 
 Elzero 
 Web 
 School' );
 // Needed Output
//  echo nl2br( echo <<< "now"
// Hello "'Elzero'"
// We Love $Programming$
// Languages Specially "PHP"  ) now; 
echo '<pre>';
echo <<<'Now'
Hello "'Elzero'" 
We Love $Programming$
Languages Specially "PHP"  
Now;
echo '</pre>';   
echo'<br>';
echo '<pre>';
print_r ([ "FrontEnd" => [ "HTML", "css", "js" => ["Vuejs" => ["v3","v4"],"reactjs","svelte"]],
"BackEnd" => ["PHP","My SQL","Security"],
"Git",
"githup",
"testing"=>["unit testing","End to End","integration" ]
]);
echo '</pre>' ;   
echo '<br>';







