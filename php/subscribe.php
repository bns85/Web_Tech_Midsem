<?php
require_once __DIR__ . '/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || $email === '') {
        $message = 'Please enter both name and email.';
    } elseif ($pdo === null) {
        $message = 'Thank you for subscribing, ' . $name . '.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO subscribers (name, email) VALUES (?, ?)');
            $stmt->execute([$name, $email]);
            $message = 'Subscribed successfully!';
        } catch (PDOException $e) {
            $message = 'You are already subscribed with this email.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Subscribe - TechNews</title>
</head>
<body>

    <h1>TECHNEWS</h1>
    <hr>

    <h2>Subscribe to TechNews</h2>

    <p>
        Subscribe to get the latest technology news,
        AI updates and gadget information.
    </p>

    <?php if ($message !== ''): ?>
        <p><b><?php echo e($message); ?></b></p>
    <?php endif; ?>

    <form method="post" action="subscribe.php">
        <label>Name:</label><br>
        <input type="text" name="name" placeholder="Enter your name" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" placeholder="Enter your email" required>
        <br><br>

        <button type="submit">SUBSCRIBE</button>
    </form>

    <br>
    <a href="abc.php">Back to Home</a>

</body>
</html>
