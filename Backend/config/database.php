<?php

$host = "localhost"; 
$username = "root"; 
$password = ""; 
$db_name = "student_management"; 

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$db_name;",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    die("Database connect Failed!" . $e->getMessage()) ;
}

?>