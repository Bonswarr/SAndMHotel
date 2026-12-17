<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$roomID = '';
$guestID = '';
$startDate = '';
$endDate = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomID = posted_value('roomID');
    $guestID = posted_value('guestID');
    $startDate = posted_value('startDate');
    $endDate = posted_value('endDate');

    if (!valid_id($roomID)) {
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
                    'INSERT INTO "Booking" ("roomID", "guestID", "startDate", "endDate") VALUES (?, ?, ?, ?)'
                );
                $statement->execute([
                    (int) $roomID,
                    (int) $guestID,
                    $startDate,
                    $endDate,
                ]);
                $message = 'Booking added.';
                $roomID = '';
                $guestID = '';
                $startDate = '';
                $endDate = '';
            } catch (PDOException $exception) {
                $error = 'The booking could not be added: ' . $exception->getMessage();
            }
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Booking Creation page
        <form method="post">
            Room ID: <input type="number" id="roomID" name="roomID" min="1" required value="<?= $roomID ?>">
            <br>
            Guest ID: <input type="number" id="guestID" name="guestID" min="1" required value="<?= $guestID ?>">
            <br>
            Start Date: <input type="date" id="startDate" name="startDate" required value="<?= $startDate ?>">
            <br>
            End Date: <input type="date" id="endDate" name="endDate" required value="<?= $endDate ?>">
            <br>
            <input type="submit" value="Create Booking">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
