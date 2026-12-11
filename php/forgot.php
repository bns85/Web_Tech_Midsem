<?php
require_once __DIR__ . '/db.php';

$message = '';
$account = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $account = trim($_POST['account'] ?? '');
    if ($account === '') {
        $message = 'Please enter your email or phone number.';
    } else {
        $message = 'If an account matches ' . $account . ', password reset instructions have been sent.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - TechNews</title>
</head>

<body>

<h1>TECHNEWS</h1>

<h2>Find Your Account</h2>

<p>Enter your email or phone number.</p>

<?php if ($message !== ''): ?>
    <p><b><?php echo e($message); ?></b></p>
<?php endif; ?>

<form action="forgot.php" method="post">

    <input type="text" name="account"
           value="<?php echo e($account); ?>"
           placeholder="Email or phone number" required>

    <br><br>

    <button type="submit">Continue</button>

</form>

<br>

<a href="login.php">Back to Login</a>
<br><br>
<a href="abc.php">Back to Home</a>

</body>
</html>
