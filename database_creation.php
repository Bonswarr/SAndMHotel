<?php

require_once 'database_connection.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS Hotel(
    hotelID INTEGER PRIMARY KEY AUTOINCREMENT,
    hotelName TEXT NOT NULL,
    hotelAddress TEXT NOT NULL,
    city TEXT NOT NULL,
    postcode VARCHAR NOT NULL,
    hotel_telNo VARCHAR NOT NULL
)");

?>