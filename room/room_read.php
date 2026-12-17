<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$roomID = query_value('roomID');
$roomNumber = query_value('roomNumber');
$roomTypeID = query_value('roomTypeID');
$hotelID = query_value('hotelID');

$sql = 'SELECT * FROM "Room"';
$conditions = [];
$values = [];
$error = '';

foreach (['roomID', 'roomTypeID', 'hotelID'] as $field) {
    $value = $$field;
    if ($value !== '' && $value !== '*') {
        if (valid_id($value)) {
            $conditions[] = '"' . $field . '" = ?';
            $values[] = (int) $value;
        } else {
            $error = ucfirst($field) . ' should be a positive whole number.';
        }
    }
}

if ($roomNumber !== '' && $roomNumber !== '*') {
    $conditions[] = '"roomNumber" LIKE ?';
    $values[] = '%' . $roomNumber . '%';
}

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$rooms = [];
if ($error === '') {
    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($values);
        $rooms = $statement->fetchAll();
    } catch (PDOException $exception) {
        $error = 'Room search failed: ' . $exception->getMessage();
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Room Read page
        <form method="get">
            Room ID: <input type="text" id="roomID" name="roomID" value="<?= $roomID ?>">
            <br>
            Room Number: <input type="text" id="roomNumber" name="roomNumber" value="<?= $roomNumber ?>">
            <br>
            Room Type ID: <input type="text" id="roomTypeID" name="roomTypeID" value="<?= $roomTypeID ?>">
            <br>
            Hotel ID: <input type="text" id="hotelID" name="hotelID" value="<?= $hotelID ?>">
            <br>
            <input type="submit" value="submit">
        </form>

        <?php if ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php elseif (!$rooms): ?>
            <p>No rooms match those filters.</p>
        <?php else: ?>
            <table border="1">
                <tr>
                    <th>Room ID</th>
                    <th>Room Number</th>
                    <th>Room Type ID</th>
                    <th>Hotel ID</th>
                </tr>
                <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?= (string) $room['roomID'] ?></td>
                        <td><?= (string) $room['roomNumber'] ?></td>
                        <td><?= (string) $room['roomTypeID'] ?></td>
                        <td><?= (string) $room['hotelID'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </body>
</html>
