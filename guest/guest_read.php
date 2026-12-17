<?php
require_once __DIR__ . '/../database_connection.php';
require_once __DIR__ . '/../crud_helpers.php';

$guestID = query_value('guestID');
$firstName = query_value('firstName');
$lastName = query_value('lastName');

$sql = 'SELECT * FROM "Guest"';
$conditions = [];
$values = [];
$error = '';

if ($guestID !== '' && $guestID !== '*') {
    if (valid_id($guestID)) {
        $conditions[] = '"guestID" = ?';
        $values[] = (int) $guestID;
    } else {
        $error = 'Guest ID should be a positive whole number.';
    }
}

if ($firstName !== '' && $firstName !== '*') {
    $conditions[] = '"firstName" LIKE ?';
    $values[] = '%' . $firstName . '%';
}
if ($lastName !== '' && $lastName !== '*') {
    $conditions[] = '"lastName" LIKE ?';
    $values[] = '%' . $lastName . '%';
}

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$guests = [];
if ($error === '') {
    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($values);
        $guests = $statement->fetchAll();
    } catch (PDOException $exception) {
        $error = 'Guest search failed: ' . $exception->getMessage();
    }
}
?>

<?php include '../sharedheader.php'; ?>
<!DOCTYPE html>
<html>
    <body>
        Guest Read page
        <form method="get">
            Guest ID: <input type="text" id="guestID" name="guestID" value="<?= $guestID ?>">
            <br>
            First Name: <input type="text" id="firstName" name="firstName" value="<?= $firstName ?>">
            <br>
            Last Name: <input type="text" id="lastName" name="lastName" value="<?= $lastName ?>">
            <br>
            <input type="submit" value="submit">
        </form>

        <?php if ($error !== ''): ?>
            <p><?= $error ?></p>
        <?php elseif (!$guests): ?>
            <p>No guests match those filters.</p>
        <?php else: ?>
            <table border="1">
                <tr>
                    <th>Guest ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                </tr>
                <?php foreach ($guests as $guest): ?>
                    <tr>
                        <td><?= (string) $guest['guestID'] ?></td>
                        <td><?= (string) $guest['firstName'] ?></td>
                        <td><?= (string) $guest['lastName'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </body>
</html>
