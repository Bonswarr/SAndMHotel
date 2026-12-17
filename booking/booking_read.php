<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$bookingID = query_value('bookingID');
$roomID = query_value('roomID');
$guestID = query_value('guestID');
$startDate = query_value('startDate');
$endDate = query_value('endDate');

$sql = 'SELECT * FROM "Booking"';
$conditions = [];
$values = [];
$error = '';

foreach (['bookingID', 'roomID', 'guestID'] as $field) {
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

if ($startDate !== '' && $startDate !== '*') {
    $conditions[] = '"startDate" = ?';
    $values[] = $startDate;
}
if ($endDate !== '' && $endDate !== '*') {
    $conditions[] = '"endDate" = ?';
    $values[] = $endDate;
}

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$bookings = [];
if ($error === '') {
    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($values);
        $bookings = $statement->fetchAll();
    } catch (PDOException $exception) {
        $error = 'Booking search failed: ' . $exception->getMessage();
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Booking Read page
        <form method="get">
            Booking ID: <input type="text" id="bookingID" name="bookingID" value="<?= $bookingID ?>">
            <br>
            Room ID: <input type="text" id="roomID" name="roomID" value="<?= $roomID ?>">
            <br>
            Guest ID: <input type="text" id="guestID" name="guestID" value="<?= $guestID ?>">
            <br>
            Start Date: <input type="text" id="startDate" name="startDate" placeholder="YYYY-MM-DD or *" value="<?= $startDate ?>">
            <br>
            End Date: <input type="text" id="endDate" name="endDate" placeholder="YYYY-MM-DD or *" value="<?= $endDate ?>">
            <br>
            <input type="submit" value="submit">
        </form>

        <?php if ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php elseif (!$bookings): ?>
            <p>No bookings match those filters.</p>
        <?php else: ?>
            <table border="1">
                <tr>
                    <th>Booking ID</th>
                    <th>Room ID</th>
                    <th>Guest ID</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= (string) $booking['bookingID'] ?></td>
                        <td><?= (string) $booking['roomID'] ?></td>
                        <td><?= (string) $booking['guestID'] ?></td>
                        <td><?= (string) $booking['startDate'] ?></td>
                        <td><?= (string) $booking['endDate'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </body>
</html>
