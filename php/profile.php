<?php
require_once __DIR__ . '/db.php';

$name = $_SESSION['user_name'] ?? '';
$email = $_SESSION['user_email'] ?? '';
$username = '';
$interests = [];
$message = '';

if ($pdo !== null && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare('SELECT first_name, last_name, username, email, interests FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if ($user) {
        $name = trim($user['first_name'] . ' ' . $user['last_name']);
        $email = $user['email'];
        $username = $user['username'] ?? '';
        $decoded = json_decode($user['interests'] ?? '[]', true);
        if (is_array($decoded)) {
            $interests = $decoded;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? $name);
    $email = trim($_POST['email'] ?? $email);
    $username = trim($_POST['username'] ?? $username);
    $interests = $_POST['interests'] ?? [];
    if (!is_array($interests)) {
        $interests = [];
    }

    if ($pdo !== null && isset($_SESSION['user_id'])) {
        $parts = preg_split('/\s+/', $name, 2);
        $firstName = $parts[0] ?? '';
        $lastName = $parts[1] ?? '';
        $stmt = $pdo->prepare('UPDATE users SET first_name = ?, last_name = ?, username = ?, email = ?, interests = ? WHERE id = ?');
        $stmt->execute([$firstName, $lastName, $username, $email, json_encode(array_values($interests)), $_SESSION['user_id']]);
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $message = 'Profile saved.';
    } else {
        $message = 'Profile updated for this session.';
    }
}

$allInterests = ['Science', 'Technology', 'Artificial Intelligence', 'Gadgets', 'Health'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Profile - TechNews</title>
</head>
<body>

    <h1>TECHNEWS</h1>
    <hr>

    <h2>My Profile</h2>

    <?php if ($message !== ''): ?>
        <p><b><?php echo e($message); ?></b></p>
    <?php endif; ?>

    <form method="post" action="profile.php">
        <h3>User Information</h3>

        <p>Name: <input type="text" name="name" value="<?php echo e($name); ?>" placeholder="Enter your name"></p>

        <p>Email: <input type="email" name="email" value="<?php echo e($email); ?>" placeholder="Enter your email"></p>

        <p>Username: <input type="text" name="username" value="<?php echo e($username); ?>" placeholder="Enter username"></p>

        <button type="submit">EDIT PROFILE</button>

        <hr>

        <h3>My Interests</h3>

        <?php foreach ($allInterests as $item): ?>
            <label>
                <input type="checkbox" name="interests[]" value="<?php echo e($item); ?>"
                    <?php echo in_array($item, $interests, true) ? 'checked' : ''; ?>>
                <?php echo e($item); ?>
            </label><br>
        <?php endforeach; ?>
        <br>

        <button type="submit">SAVE</button>
    </form>

    <hr>

    <a href="abc.php">Back to Home</a>

</body>
</html>
