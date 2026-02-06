<?php
require "includes/db.php";

// Grab form data
$first_name = $_POST["first_name"] ?? "";
$last_name  = $_POST["last_name"] ?? "";
$email      = $_POST["email"] ?? "";

// INSERT only if data exists (prevents empty inserts)
if ($first_name && $last_name && $email) {
    $sql = "INSERT INTO subscribers (first_name, last_name, email)
            VALUES (:first_name, :last_name, :email)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":first_name" => $first_name,
        ":last_name"  => $last_name,
        ":email"      => $email
    ]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>
</head>
<body>

<h1>Thank You for Subscribing</h1>

<p>
    Thanks, <?php echo htmlspecialchars($first_name); ?>!
    You have been added to our mailing list.
</p>

<p>
    <a href="subscribers.php">View Subscribers</a>
</p>

</body>
</html>
