<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$hotelID = query_value('hotelID');
$hotelName = query_value('hotelName');
$hotelAddress = query_value('hotelAddress');
$city = query_value('city');
$postcode = query_value('postcode');
$hotel_telNo = query_value('hotel_telNo');

$sql = 'SELECT * FROM "Hotel"';
$conditions = [];
$values = [];
$error = '';

if ($hotelID !== '' && $hotelID !== '*') {
    if (valid_id($hotelID)) {
        $conditions[] = '"hotelID" = ?';
        $values[] = (int) $hotelID;
    } else {
        $error = 'Hotel ID should be a number above zero.';
    }
}

if ($hotelName !== '' && $hotelName !== '*') {
    $conditions[] = '"hotelName" LIKE ?';
    $values[] = '%' . $hotelName . '%';
}
if ($hotelAddress !== '' && $hotelAddress !== '*') {
    $conditions[] = '"hotelAddress" LIKE ?';
    $values[] = '%' . $hotelAddress . '%';
}
if ($city !== '' && $city !== '*') {
    $conditions[] = '"city" LIKE ?';
    $values[] = '%' . $city . '%';
}
if ($postcode !== '' && $postcode !== '*') {
    $conditions[] = '"postcode" LIKE ?';
    $values[] = '%' . $postcode . '%';
}
if ($hotel_telNo !== '' && $hotel_telNo !== '*') {
    $conditions[] = '"hotel_telNo" LIKE ?';
    $values[] = '%' . $hotel_telNo . '%';
}

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$hotels = [];
if ($error === '') {
    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($values);
        $hotels = $statement->fetchAll();
    } catch (PDOException $exception) {
        $error = 'Hotel search failed: ' . $exception->getMessage();
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Hotel Read page
        <form method="get">
            Hotel ID: <input type="text" id="hotelID" name="hotelID" value="<?= $hotelID ?>">
            <br>
            Name: <input type="text" id="hotelName" name="hotelName" value="<?= $hotelName ?>">
            <br>
            Address: <input type="text" id="hotelAddress" name="hotelAddress" value="<?= $hotelAddress ?>">
            <br>
            City: <input type="text" id="city" name="city" value="<?= $city ?>">
            <br>
            Postcode: <input type="text" id="postcode" name="postcode" value="<?= $postcode ?>">
            <br>
            Telephone Number: <input type="text" id="hotel_telNo" name="hotel_telNo" value="<?= $hotel_telNo ?>">
            <br>
            <input type="submit" value="submit">
        </form>

        <?php if ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php elseif (!$hotels): ?>
            <p>No hotels match those filters.</p>
        <?php else: ?>
            <table border="1">
                <tr>
                    <th>Hotel ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Postcode</th>
                    <th>Telephone Number</th>
                </tr>
                <?php foreach ($hotels as $hotel): ?>
                    <tr>
                        <td><?= (string) $hotel['hotelID'] ?></td>
                        <td><?= (string) $hotel['hotelName'] ?></td>
                        <td><?= (string) $hotel['hotelAddress'] ?></td>
                        <td><?= (string) $hotel['city'] ?></td>
                        <td><?= (string) $hotel['postcode'] ?></td>
                        <td><?= (string) $hotel['hotel_telNo'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </body>
</html>
