<?php
$host = "103.139.203.43";
$user = "sql_nhom55_itimi";
$pass = "41bc7f60203538";
$db   = "sql_nhom55_itimi";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>