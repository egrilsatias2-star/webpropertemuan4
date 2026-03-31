<?php
$host = "localhost"; 
$username = "root";  
$password = "";     
$database = "modul_webpro"; 

$conn = new mysqli(hostname: $host, username: $username, password: $password, database: $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
    echo "Koneksi ke database berhasil!";
}

$conn->close();
?>