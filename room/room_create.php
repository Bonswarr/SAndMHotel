<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$roomNumber = '';
$roomTypeID = '';
$hotelID = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomNumber = posted_value('roomNumber');
    $roomTypeID = posted_value('roomTypeID');
    $hotelID = posted_value('hotelID');

    if ($roomNumber === '') {
        $error = 'Enter the room number.';
    } elseif (!valid_id($roomTypeID)) {
        $error = 'Room Type ID must be greater than zero.';
    } elseif (!valid_id($hotelID)) {
        $error = 'Hotel ID must be greater than zero.';
    } else {
        try {
            $statement = $pdo->prepare(
                'INSERT INTO "Room" ("roomNumber", "roomTypeID", "hotelID") VALUES (?, ?, ?)'
            );
            $statement->execute([$roomNumber, (int) $roomTypeID, (int) $hotelID]);
            $message = 'Room added.';
            $roomNumber = '';
            $roomTypeID = '';
            $hotelID = '';
        } catch (PDOException $exception) {
            $error = 'The room could not be added: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Room Creation page
        <form method="post">
            Room Number: <input type="text" id="roomNumber" name="roomNumber" required value="<?= $roomNumber ?>">
            <br>
            Room Type ID: <input type="number" id="roomTypeID" name="roomTypeID" min="1" required value="<?= $roomTypeID ?>">
            <br>
            Hotel ID: <input type="number" id="hotelID" name="hotelID" min="1" required value="<?= $hotelID ?>">
            <br>
            <input type="submit" value="Create Room">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
