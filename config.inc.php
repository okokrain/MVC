<?php

$db_server = 'localhost';
$db_user = '100196_DB';
$db_password = 'Chabbel123';
$db_name = '100196_DB';


$mysqli = new mysqli($db_server, $db_user, $db_password, $db_name);


if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
} else {
    echo "Connected successfully!";
}

?>
