<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$roomID = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomID = posted_value('roomID');

    if (!valid_id($roomID)) {
        $error = 'Room ID should be a number greater than zero.';
    } else {
        try {
            $statement = $pdo->prepare('DELETE FROM "Room" WHERE "roomID" = ?');
            $statement->execute([(int) $roomID]);

            if ($statement->rowCount() > 0) {
                $message = 'Room deleted.';
            } else {
                $error = 'That room was not found.';
            }
        } catch (PDOException $exception) {
            $error = 'The room could not be deleted: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Room Delete page
        <form method="post">
            Room ID: <input type="number" id="roomID" name="roomID" min="1" required value="<?= $roomID ?>">
            <br>
            <input type="submit" value="Delete Room">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
