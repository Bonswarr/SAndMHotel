<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$roomTypeName = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomTypeName = posted_value('roomTypeName');

    if ($roomTypeName === '') {
        $error = 'Please enter a room type name.';
    } else {
        try {
            $statement = $pdo->prepare('INSERT INTO "RoomType" ("roomTypeName") VALUES (?)');
            $statement->execute([$roomTypeName]);
            $message = 'Room type added.';
            $roomTypeName = '';
        } catch (PDOException $exception) {
            $error = 'Could not add that room type: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        RoomType Creation page
        <form method="post">
            Name: <input type="text" id="roomTypeName" name="roomTypeName" required value="<?= $roomTypeName ?>">
            <br>
            <input type="submit" value="Create Room Type">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
