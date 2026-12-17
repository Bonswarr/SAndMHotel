<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$bookingID = '';
$roomID = '';
$guestID = '';
$startDate = '';
$endDate = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookingID = posted_value('bookingID');
    $roomID = posted_value('roomID');
    $guestID = posted_value('guestID');
    $startDate = posted_value('startDate');
    $endDate = posted_value('endDate');

    if (!valid_id($bookingID)) {
        $error = 'Booking ID must be a positive whole number.';
    } elseif (!valid_id($roomID)) {
        $error = 'Room ID must be greater than zero.';
    } elseif (!valid_id($guestID)) {
        $error = 'Guest ID must be greater than zero.';
    } elseif (!valid_date($startDate)) {
        $error = 'Use a real start date in YYYY-MM-DD format.';
    } elseif (!valid_date($endDate)) {
        $error = 'Use a real end date in YYYY-MM-DD format.';
    } else {
        if ($endDate < $startDate) {
            $error = 'End date must be on or after the start date.';
        } else {
            try {
                $statement = $pdo->prepare(
                    'UPDATE "Booking" SET "roomID" = ?, "guestID" = ?, "startDate" = ?, "endDate" = ? WHERE "bookingID" = ?'
                );
                $statement->execute([
                    (int) $roomID,
                    (int) $guestID,
                    $startDate,
                    $endDate,
                    (int) $bookingID,
                ]);

                if ($statement->rowCount() > 0) {
                    $message = 'Booking saved.';
                } else {
                    $statement = $pdo->prepare('SELECT 1 FROM "Booking" WHERE "bookingID" = ?');
                    $statement->execute([(int) $bookingID]);

                    if ($statement->fetchColumn() !== false) {
                        $message = 'No changes to save.';
                    } else {
                        $error = 'No booking has that ID.';
                    }
                }
            } catch (PDOException $exception) {
                $error = 'The booking changes could not be saved: ' . $exception->getMessage();
            }
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Booking Update page
        <form method="post">
            Booking ID: <input type="number" id="bookingID" name="bookingID" min="1" required value="<?= $bookingID ?>">
            <br>
            New Room ID: <input type="number" id="roomID" name="roomID" min="1" required value="<?= $roomID ?>">
            <br>
            New Guest ID: <input type="number" id="guestID" name="guestID" min="1" required value="<?= $guestID ?>">
            <br>
            New Start Date: <input type="date" id="startDate" name="startDate" required value="<?= $startDate ?>">
            <br>
            New End Date: <input type="date" id="endDate" name="endDate" required value="<?= $endDate ?>">
            <br>
            <input type="submit" value="Update Booking">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
