<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$guestID = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guestID = posted_value('guestID');

    if (!valid_id($guestID)) {
        $error = 'Guest ID must be a whole number above zero.';
    } else {
        try {
            $statement = $pdo->prepare('DELETE FROM "Guest" WHERE "guestID" = ?');
            $statement->execute([(int) $guestID]);

            if ($statement->rowCount() > 0) {
                $message = 'Guest removed.';
            } else {
                $error = 'No guest has that ID.';
            }
        } catch (PDOException $exception) {
            $error = 'Could not remove that guest: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Guest Delete page
        <p>Deleting a guest also deletes their bookings.</p>
        <form method="post" onsubmit="return confirm('Deleting this guest also deletes their bookings. Continue?')">
            Guest ID: <input type="number" id="guestID" name="guestID" min="1" required value="<?= $guestID ?>">
            <br>
            <input type="submit" value="Delete Guest">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
