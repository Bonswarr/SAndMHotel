<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$roomTypeID = query_value('roomTypeID');
$roomTypeName = query_value('roomTypeName');

$sql = 'SELECT * FROM "RoomType"';
$conditions = [];
$values = [];
$error = '';

if ($roomTypeID !== '' && $roomTypeID !== '*') {
    if (valid_id($roomTypeID)) {
        $conditions[] = '"roomTypeID" = ?';
        $values[] = (int) $roomTypeID;
    } else {
        $error = 'Room Type ID should be a positive whole number.';
    }
}

if ($roomTypeName !== '' && $roomTypeName !== '*') {
    $conditions[] = '"roomTypeName" LIKE ?';
    $values[] = '%' . $roomTypeName . '%';
}

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$roomTypes = [];
if ($error === '') {
    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($values);
        $roomTypes = $statement->fetchAll();
    } catch (PDOException $exception) {
        $error = 'Room type search failed: ' . $exception->getMessage();
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        RoomType Read page
        <form method="get">
            RoomType ID: <input type="text" id="roomTypeID" name="roomTypeID" value="<?= $roomTypeID ?>">
            <br>
            Name: <input type="text" id="roomTypeName" name="roomTypeName" value="<?= $roomTypeName ?>">
            <br>
            <input type="submit" value="submit">
        </form>

        <?php if ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php elseif (!$roomTypes): ?>
            <p>No room types match those filters.</p>
        <?php else: ?>
            <table border="1">
                <tr>
                    <th>Room Type ID</th>
                    <th>Name</th>
                </tr>
                <?php foreach ($roomTypes as $roomType): ?>
                    <tr>
                        <td><?= (string) $roomType['roomTypeID'] ?></td>
                        <td><?= (string) $roomType['roomTypeName'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </body>
</html>
