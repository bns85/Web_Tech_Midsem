<?php
require_once __DIR__ . '/db.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email_id'] ?? '');
    $password = $_POST['pswd'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter email and password.';
    } elseif ($pdo === null) {
        $error = $dbError;
    } else {
        $stmt = $pdo->prepare('SELECT id, first_name, last_name, email, password FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = trim($user['first_name'] . ' ' . $user['last_name']);
            header('Location: profile.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - TechNews</title>
</head>

<body>

<h1>TECHNEWS</h1>

<h2>Login</h2>

<?php if ($error !== ''): ?>
    <p><b><?php echo e($error); ?></b></p>
<?php endif; ?>

<form name="login" method="post" action="login.php">

<table>

<tr>
    <td><label for="email_id">Email id</label></td>
    <td><input type="email" id="email_id" name="email_id" value="<?php echo e($email); ?>" required></td>
</tr>

<tr>
    <td><label for="pswd">Password</label></td>
    <td><input type="password" id="pswd" name="pswd" required></td>
</tr>

<tr>
    <td><label for="login_btn">Login</label></td>
    <td><input type="submit" id="login_btn" value="Login"></td>
</tr>

<tr>
    <td></td>
    <td><a href="forgot.php">Forgotten password?</a></td>
</tr>

<tr>
    <td></td>
    <td><a href="create.php">Create new account</a></td>
</tr>

</table>

</form>

<br>

<a href="abc.php">Back to Home</a>

</body>
</html>
