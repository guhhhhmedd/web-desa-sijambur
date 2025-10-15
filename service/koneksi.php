<?php

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "MPTI";

$db = mysqli_connect(hostname: $hostname, username: $username, password: $password, database: $database_name);

if ($db->connect_error){
    echo "koneksi mati";
    die("mati");
}

?>