<?php

require_once 'database_connection.php';

try {
    $existingRows = $pdo->query(
        'SELECT (SELECT COUNT(*) FROM "Hotel")
            + (SELECT COUNT(*) FROM "RoomType")
            + (SELECT COUNT(*) FROM "Room")
            + (SELECT COUNT(*) FROM "Guest")
            + (SELECT COUNT(*) FROM "Booking")'
    )->fetchColumn();

    if ($existingRows == 0) {
        $pdo->beginTransaction();

        $populationData = <<<SQL
            INSERT INTO "Hotel" ("hotelID", "hotelName", "hotelAddress", "city", "postcode", "hotel_telNo") VALUES
            (1, 'S&M Hotel', '1 Sheffield Street', 'Sheffield', 'S2 2XY', '020 1234 5678'),
            (2, 'Hallam Hotel', '8 Hallam Road', 'Sheffield', 'S1 1AB', '020 1231 1213'),
            (3, 'City Centre Hotel', '15 High Street', 'Sheffield', 'S1 2GA', '020 1234 5679'),
            (4, 'Parkside Hotel', '22 Park Road', 'Sheffield', 'S3 8AB', '020 1234 5680'),
            (5, 'Station Hotel', '5 Station Road', 'Sheffield', 'S4 7UD', '020 1234 5681');

            INSERT INTO "RoomType" ("roomTypeID", "roomTypeName") VALUES
            (1, 'Single'),
            (2, 'Double'),
            (3, 'Suite'),
            (4, 'Family'),
            (5, 'Accessible');

            INSERT INTO "Guest" ("guestID", "firstName", "lastName") VALUES
            (1, 'Alex', 'Smith'),
            (2, 'Testfirstname', 'Testlastname'),
            (3, 'Steve', 'Jones'),
            (4, 'Morgan', 'Taylor'),
            (5, 'Jamie', 'Brown');

            INSERT INTO "Room" ("roomID", "roomNumber", "roomTypeID", "hotelID") VALUES
            (1, '101', 1, 1),
            (2, '101', 2, 2),
            (3, '101', 3, 3),
            (4, '101', 4, 4),
            (5, '101', 5, 5);

            INSERT INTO "Booking" ("bookingID", "roomID", "guestID", "startDate", "endDate") VALUES
            (1, 1, 1, '2026-12-07', '2026-12-10'),
            (2, 4, 2, '2026-12-07', '2026-12-12'),
            (3, 3, 3, '2026-12-08', '2026-12-09'),
            (4, 2, 4, '2026-12-10', '2026-12-12'),
            (5, 5, 5, '2026-12-11', '2026-12-14');
            SQL;

        $pdo->exec($populationData);
        $pdo->commit();
    }
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die("Database population failed: " . $e->getMessage() . PHP_EOL);
}
?>
