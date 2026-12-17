<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$hotelName = '';
$hotelAddress = '';
$city = '';
$postcode = '';
$hotel_telNo = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotelName = posted_value('hotelName');
    $hotelAddress = posted_value('hotelAddress');
    $city = posted_value('city');
    $postcode = posted_value('postcode');
    $hotel_telNo = posted_value('hotel_telNo');

    if ($hotelName === '') {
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
                'INSERT INTO "Hotel" ("hotelName", "hotelAddress", "city", "postcode", "hotel_telNo") VALUES (?, ?, ?, ?, ?)'
            );
            $statement->execute([
                $hotelName,
                $hotelAddress,
                $city,
                $postcode,
                $hotel_telNo === '' ? null : $hotel_telNo,
            ]);
            $message = 'Hotel added.';
            $hotelName = '';
            $hotelAddress = '';
            $city = '';
            $postcode = '';
            $hotel_telNo = '';
        } catch (PDOException $exception) {
            $error = 'The hotel could not be added: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Hotel Creation page
        <form method="post">
            Name: <input type="text" id="hotelName" name="hotelName" required value="<?= $hotelName ?>">
            <br>
            Address: <input type="text" id="hotelAddress" name="hotelAddress" required value="<?= $hotelAddress ?>">
            <br>
            City: <input type="text" id="city" name="city" required value="<?= $city ?>">
            <br>
            Postcode: <input type="text" id="postcode" name="postcode" required value="<?= $postcode ?>">
            <br>
            Telephone Number: <input type="text" id="hotel_telNo" name="hotel_telNo" value="<?= $hotel_telNo ?>">
            <br>
            <input type="submit" value="Create Hotel">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>