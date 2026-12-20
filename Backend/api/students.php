<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "../config/database.php";
require_once "../Models/student.php";

$students = new Student($conn);

$data = $students->getAll();

echo json_encode($data);

?>