<?php

require_once 'database_connection.php';

try {
    $schema = <<<SQL
        CREATE TABLE IF NOT EXISTS "Hotel" (
        "hotelID" INTEGER PRIMARY KEY AUTOINCREMENT,
        "hotelName" TEXT NOT NULL,
        "hotelAddress" TEXT NOT NULL,
        "city" TEXT NOT NULL,
        "postcode" TEXT NOT NULL,
        "hotel_telNo" TEXT
        );

        CREATE TABLE IF NOT EXISTS "RoomType" (
        "roomTypeID" INTEGER PRIMARY KEY AUTOINCREMENT,
        "roomTypeName" TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS "Room" (
        "roomID" INTEGER PRIMARY KEY AUTOINCREMENT,
        "roomNumber" TEXT NOT NULL,
        "roomTypeID" INTEGER NOT NULL,
        "hotelID" INTEGER NOT NULL,
        UNIQUE ("hotelID", "roomNumber"),
        FOREIGN KEY ("roomTypeID") REFERENCES "RoomType" ("roomTypeID") ON DELETE RESTRICT,
        FOREIGN KEY ("hotelID") REFERENCES "Hotel" ("hotelID") ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS "Guest" (
        "guestID" INTEGER PRIMARY KEY AUTOINCREMENT,
        "firstName" TEXT NOT NULL,
        "lastName" TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS "Booking" (
        "bookingID" INTEGER PRIMARY KEY AUTOINCREMENT,
        "hotelID" INTEGER NOT NULL,
        "guestID" INTEGER NOT NULL,
        "startDate" TEXT NOT NULL,
        "endDate" TEXT NOT NULL,
        FOREIGN KEY ("hotelID") REFERENCES "Hotel" ("hotelID") ON DELETE CASCADE,
        FOREIGN KEY ("guestID") REFERENCES "Guest" ("guestID") ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS "BookingRoomBridge" (
        "bookingID" INTEGER NOT NULL,
        "roomID" INTEGER NOT NULL,
        PRIMARY KEY ("bookingID", "roomID"),
        FOREIGN KEY ("bookingID") REFERENCES "Booking" ("bookingID") ON DELETE CASCADE,
        FOREIGN KEY ("roomID") REFERENCES "Room" ("roomID") ON DELETE CASCADE
        );
        SQL;

        $pdo->exec($schema);
            echo "Database setup complete! Tables created in: " . $databasePath . PHP_EOL;
        } catch (PDOException $e) {
            die("Database setup failed: " . $e->getMessage() . PHP_EOL);
        }
?>