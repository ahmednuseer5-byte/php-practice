<?php
$a = "Elzero Courses";
echo '<br>';
$name = "elzero";
$$name = "Web";
echo '<br>';
echo $$name;
echo '<br>';
echo $elzero;
echo '<br>';
echo "hello $elzero";
echo '<br>';
echo "hello ${$name}";
echo '<br>';
echo 'web';
echo '<br>';
$a = 200;
$b = &$a;
$a = 100;
echo $b; // 100
echo '<pre>';
print_r ( $_SERVER ['DOCUMENT_ROOT'] ) ;
echo '<br>';
print_r ( $_SERVER ['SERVER_NAME']);
echo '<br>';
print_r ( $_SERVER ['SystemRoot']);
echo '<br>';
print_r ( $_SERVER ['OPENSSL_CONF']);
echo '<br>';
print_r( $_SERVER  ['MYSQL_HOME']);
echo '</pre>';
// "C:/xampp/htdocs"
// "localhost"
// "C:\WINDOWS"
// "C:/xampp/apache/bin/openssl.cnf"
// \xampp\mysql\bin
echo +"60";
echo '<br>';
print_r(__FILE__);
echo '<br>';
print_r(__DIR__);

// "C:\xampp\htdocs\elzero\index.php"
// "C:\xampp\htdocs\elzero"
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Elzero Courses">
    <title>Welcome To Elzero Courses</title>
  </head>
  <body>
    <h1><?php echo $a ?></h1>
    <p>Here In <?php echo $a ?> We Provide Front-End And Back-End Courses</p>
    <hr>
    <div><?php echo $a ?> Is The What You Need.</div>
    <footer>All Right Reserved To <?php echo $a ?></footer>
  </body>
</html>
