<?php
$host = "localhost";
$username ="root";
$password = "8223cc68";
$dbname = "phpproject";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// db_connect.php now only provides $conn. Querying and output should be
// done in the script that includes this file.
?>