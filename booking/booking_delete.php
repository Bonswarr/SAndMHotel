<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$bookingID = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookingID = posted_value('bookingID');

    if (!valid_id($bookingID)) {
        $error = 'Booking ID must be a whole number above zero.';
    } else {
        try {
            $statement = $pdo->prepare('DELETE FROM "Booking" WHERE "bookingID" = ?');
            $statement->execute([(int) $bookingID]);

            if ($statement->rowCount() > 0) {
                $message = 'Booking deleted.';
            } else {
                $error = 'That booking was not found.';
            }
        } catch (PDOException $exception) {
            $error = 'The booking could not be deleted: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Booking Delete page
        <form method="post">
            Booking ID: <input type="number" id="bookingID" name="bookingID" min="1" required value="<?= $bookingID ?>">
            <br>
            <input type="submit" value="Delete Booking">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
