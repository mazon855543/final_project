<?php

$is_localhost = ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['SERVER_ADDR'] == '127.0.0.1');

if ($is_localhost) {
  
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "mazen_store_db";
    define('BASE_URL', '/mazen ashraf final project1/');
} else {

    $host = "localhost"; 
    $user = "u123456789_mazen"; 
    $pass = "your_strong_password";
    $db = "u123456789_mazen_db";
    define('BASE_URL', '/'); 
}

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    if ($is_localhost) {
        die("Connection failed: " . $conn->connect_error);
    } else {
        die("Database connection error. Please contact administrator.");
    }
}

if (!$is_localhost) {
    error_reporting(0);
    ini_set('display_errors', 0);
}

$conn->set_charset("utf8mb4");
?>
