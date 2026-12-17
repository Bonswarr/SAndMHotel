<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$roomID = '';
$roomNumber = '';
$roomTypeID = '';
$hotelID = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomID = posted_value('roomID');
    $roomNumber = posted_value('roomNumber');
    $roomTypeID = posted_value('roomTypeID');
    $hotelID = posted_value('hotelID');

    if (!valid_id($roomID)) {
        $error = 'Room ID should be a positive whole number.';
    } elseif ($roomNumber === '') {
        $error = 'Enter the room number.';
    } elseif (!valid_id($roomTypeID)) {
        $error = 'Room Type ID must be greater than zero.';
    } elseif (!valid_id($hotelID)) {
        $error = 'Hotel ID must be greater than zero.';
    } else {
        try {
            $statement = $pdo->prepare(
                'UPDATE "Room" SET "roomNumber" = ?, "roomTypeID" = ?, "hotelID" = ? WHERE "roomID" = ?'
            );
            $statement->execute([
                $roomNumber,
                (int) $roomTypeID,
                (int) $hotelID,
                (int) $roomID,
            ]);

            if ($statement->rowCount() > 0) {
                $message = 'Room details saved.';
            } else {
                $statement = $pdo->prepare('SELECT 1 FROM "Room" WHERE "roomID" = ?');
                $statement->execute([(int) $roomID]);

                if ($statement->fetchColumn() !== false) {
                    $message = 'No changes to save.';
                } else {
                    $error = 'No room has that ID.';
                }
            }
        } catch (PDOException $exception) {
            $error = 'The room changes could not be saved: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Room Update page
        <form method="post">
            Room ID: <input type="number" id="roomID" name="roomID" min="1" required value="<?= $roomID ?>">
            <br>
            New Room Number: <input type="text" id="roomNumber" name="roomNumber" required value="<?= $roomNumber ?>">
            <br>
            New Room Type ID: <input type="number" id="roomTypeID" name="roomTypeID" min="1" required value="<?= $roomTypeID ?>">
            <br>
            New Hotel ID: <input type="number" id="hotelID" name="hotelID" min="1" required value="<?= $hotelID ?>">
            <br>
            <input type="submit" value="Update Room">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
