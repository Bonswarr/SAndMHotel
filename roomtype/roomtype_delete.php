<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$roomTypeID = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomTypeID = posted_value('roomTypeID');

    if (!valid_id($roomTypeID)) {
        $error = 'Room Type ID needs to be above zero.';
    } else {
        try {
            $statement = $pdo->prepare('DELETE FROM "RoomType" WHERE "roomTypeID" = ?');
            $statement->execute([(int) $roomTypeID]);

            if ($statement->rowCount() > 0) {
                $message = 'Room type removed.';
            } else {
                $error = 'No room type matches that ID.';
            }
        } catch (PDOException $exception) {
            $error = 'Could not remove that room type: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        RoomType Delete page
        <form method="post">
            RoomType ID: <input type="number" id="roomTypeID" name="roomTypeID" min="1" required value="<?= $roomTypeID ?>">
            <br>
            <input type="submit" value="Delete Room Type">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
