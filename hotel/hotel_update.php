<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$hotelID = '';
$hotelName = '';
$hotelAddress = '';
$city = '';
$postcode = '';
$hotel_telNo = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotelID = posted_value('hotelID');
    $hotelName = posted_value('hotelName');
    $hotelAddress = posted_value('hotelAddress');
    $city = posted_value('city');
    $postcode = posted_value('postcode');
    $hotel_telNo = posted_value('hotel_telNo');

    if (!valid_id($hotelID)) {
        $error = 'Give me a hotel ID greater than zero.';
    } elseif ($hotelName === '') {
        $error = 'The hotel needs a name.';
    } elseif ($hotelAddress === '') {
        $error = 'Please enter the hotel address.';
    } elseif ($city === '') {
        $error = 'City cannot be blank.';
    } elseif ($postcode === '') {
        $error = 'Postcode cannot be blank.';
    } else {
        try {
            $statement = $pdo->prepare(
                'UPDATE "Hotel" SET "hotelName" = ?, "hotelAddress" = ?, "city" = ?, "postcode" = ?, "hotel_telNo" = ? WHERE "hotelID" = ?'
            );
            $statement->execute([
                $hotelName,
                $hotelAddress,
                $city,
                $postcode,
                $hotel_telNo === '' ? null : $hotel_telNo,
                (int) $hotelID,
            ]);

            if ($statement->rowCount() > 0) {
                $message = 'Hotel details saved.';
            } else {
                $statement = $pdo->prepare('SELECT 1 FROM "Hotel" WHERE "hotelID" = ?');
                $statement->execute([(int) $hotelID]);

                if ($statement->fetchColumn() !== false) {
                    $message = 'Nothing changed.';
                } else {
                    $error = 'No hotel has that ID.';
                }
            }
        } catch (PDOException $exception) {
            $error = 'Changes to this hotel could not be saved: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Hotel Update page
        <form method="post">
            Hotel ID: <input type="number" id="hotelID" name="hotelID" min="1" required value="<?= $hotelID ?>">
            <br>
            New Name: <input type="text" id="hotelName" name="hotelName" required value="<?= $hotelName ?>">
            <br>
            New Address: <input type="text" id="hotelAddress" name="hotelAddress" required value="<?= $hotelAddress ?>">
            <br>
            New City: <input type="text" id="city" name="city" required value="<?= $city ?>">
            <br>
            New Postcode: <input type="text" id="postcode" name="postcode" required value="<?= $postcode ?>">
            <br>
            New Telephone Number: <input type="text" id="hotel_telNo" name="hotel_telNo" value="<?= $hotel_telNo ?>">
            <br>
            <input type="submit" value="Update Hotel">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
