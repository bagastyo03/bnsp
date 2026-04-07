<?php
$mysqli = new mysqli("127.0.0.1", "root", "");
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}
if (!$mysqli->query("CREATE DATABASE IF NOT EXISTS ujikom")) {
    echo "Table creation failed: (" . $mysqli->errno . ") " . $mysqli->error;
}
echo "Success\n";
