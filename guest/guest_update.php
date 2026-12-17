<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$guestID = '';
$firstName = '';
$lastName = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guestID = posted_value('guestID');
    $firstName = posted_value('firstName');
    $lastName = posted_value('lastName');

    if (!valid_id($guestID)) {
        $error = 'Guest ID must be a whole number above zero.';
    } elseif ($firstName === '') {
        $error = 'Please add a first name.';
    } elseif ($lastName === '') {
        $error = 'A last name is needed too.';
    } else {
        try {
            $statement = $pdo->prepare(
                'UPDATE "Guest" SET "firstName" = ?, "lastName" = ? WHERE "guestID" = ?'
            );
            $statement->execute([$firstName, $lastName, (int) $guestID]);

            if ($statement->rowCount() > 0) {
                $message = 'Guest saved.';
            } else {
                $statement = $pdo->prepare('SELECT 1 FROM "Guest" WHERE "guestID" = ?');
                $statement->execute([(int) $guestID]);

                if ($statement->fetchColumn() !== false) {
                    $message = 'No changes to save.';
                } else {
                    $error = 'No guest has that ID.';
                }
            }
        } catch (PDOException $exception) {
            $error = 'Could not save this guest: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Guest Update page
        <form method="post">
            Guest ID: <input type="number" id="guestID" name="guestID" min="1" required value="<?= $guestID ?>">
            <br>
            New First Name: <input type="text" id="firstName" name="firstName" required value="<?= $firstName ?>">
            <br>
            New Last Name: <input type="text" id="lastName" name="lastName" required value="<?= $lastName ?>">
            <br>
            <input type="submit" value="Update Guest">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
