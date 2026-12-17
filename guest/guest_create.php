<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$firstName = '';
$lastName = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = posted_value('firstName');
    $lastName = posted_value('lastName');

    if ($firstName === '') {
        $error = 'Please add a first name.';
    } elseif ($lastName === '') {
        $error = 'A last name is needed too.';
    } else {
        try {
            $statement = $pdo->prepare('INSERT INTO "Guest" ("firstName", "lastName") VALUES (?, ?)');
            $statement->execute([$firstName, $lastName]);
            $message = 'Guest added.';
            $firstName = '';
            $lastName = '';
        } catch (PDOException $exception) {
            $error = 'The guest was not added: ' . $exception->getMessage();
        }
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Guest Creation page
        <form method="post">
            First Name: <input type="text" id="firstName" name="firstName" required value="<?= $firstName ?>">
            <br>
            Last Name: <input type="text" id="lastName" name="lastName" required value="<?= $lastName ?>">
            <br>
            <input type="submit" value="Create Guest">
        </form>

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php elseif ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php endif; ?>
    </body>
</html>
