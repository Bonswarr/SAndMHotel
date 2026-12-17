<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$roomTypeID = '';
$roomTypeName = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomTypeID = posted_value('roomTypeID');
    $roomTypeName = posted_value('roomTypeName');

    if (!valid_id($roomTypeID)) {
        $error = 'Room Type ID should be a number above zero.';
    } elseif ($roomTypeName === '') {
        $error = 'Room type name is required.';
    } else {
        try {
            $statement = $pdo->prepare(
                'UPDATE "RoomType" SET "roomTypeName" = ? WHERE "roomTypeID" = ?'
            );
            $statement->execute([$roomTypeName, (int) $roomTypeID]);

            if ($statement->rowCount() > 0) {
                $message = 'Room type saved.';
            } else {
                $statement = $pdo->prepare('SELECT 1 FROM "RoomType" WHERE "roomTypeID" = ?');
                $statement->execute([(int) $roomTypeID]);

                if ($statement->fetchColumn() !== false) {
                    $message = 'No changes to save.';
                } else {
                    $error = 'No room type has that ID.';
                }
            }
        } catch (PDOException $exception) {
            $error = 'Could not save the room type: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        RoomType Update page
        <form method="post">
            RoomType ID: <input type="number" id="roomTypeID" name="roomTypeID" min="1" required value="<?= $roomTypeID ?>">
            <br>
            New Name: <input type="text" id="roomTypeName" name="roomTypeName" required value="<?= $roomTypeName ?>">
            <br>
            <input type="submit" value="Update Room Type">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
