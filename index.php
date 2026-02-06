<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subscribe to Our Mailing List</title>
</head>
<body>

    <h1>Subscribe to Our Mailing List</h1>

    <form method="post" action="process.php">

        <label for="first_name">First Name</label>
        <input type="text" name="first_name" id="first_name" required>

        <label for="last_name">Last Name</label>
        <input type="text" name="last_name" id="last_name" required>

        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" required>

        <button type="submit">Subscribe</button>

    </form>

    <p>
        <a href="subscribers.php">View Subscribers</a>
    </p>

</body>
</html>
