<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$hotelID = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotelID = posted_value('hotelID');

    if (!valid_id($hotelID)) {
        $error = 'Hotel ID should be a number above zero.';
    } else {
        try {
            $statement = $pdo->prepare('DELETE FROM "Hotel" WHERE "hotelID" = ?');
            $statement->execute([(int) $hotelID]);

            if ($statement->rowCount() > 0) {
                $message = 'Hotel deleted.';
            } else {
                $error = 'That hotel does not exist.';
            }
        } catch (PDOException $exception) {
            $error = 'Could not delete the hotel: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Hotel Delete page
        <p>Deleting a hotel also deletes its rooms and their bookings.</p>
        <form method="post" onsubmit="return confirm('Deleting this hotel also deletes its rooms and their bookings. Continue?')">
            Hotel ID: <input type="number" id="hotelID" name="hotelID" min="1" required value="<?= $hotelID ?>">
            <br>
            <input type="submit" value="Delete Hotel">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
