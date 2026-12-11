<?php
require_once __DIR__ . '/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $day = trim($_POST['dob_day'] ?? '');
    $month = trim($_POST['dob_month'] ?? '');
    $year = trim($_POST['dob_year'] ?? '');
    $gender = trim($_POST['gender'] ?? '');

    if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
        $message = 'Please fill in all required fields.';
    } elseif ($pdo === null) {
        $message = $dbError;
    } else {
        $dob = "$day $month $year";
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (first_name, last_name, username, email, password, dob, gender) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$firstName, $lastName, $firstName, $email, $hash, $dob, $gender]);
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            $message = 'Could not create account (email may already be registered).';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Account - TechNews</title>
</head>

<body>

<h1>TECHNEWS</h1>

<h2>Create New Account</h2>

<?php if ($message !== ''): ?>
    <p><b><?php echo e($message); ?></b></p>
<?php endif; ?>

<form method="post" action="create.php">
<table>

<tr>
<td>First Name</td>
<td><input type="text" name="first_name" required></td>
</tr>

<tr>
<td>Last Name</td>
<td><input type="text" name="last_name" required></td>
</tr>

<tr>
<td>Email</td>
<td><input type="email" name="email" required></td>
</tr>

<tr>
<td>Password</td>
<td><input type="password" name="password" required></td>
</tr>

<tr>
<td>Date of Birth</td>
<td>
<select name="dob_day">
<option value="">Day</option>
<option value="1">1</option>
</select>

<select name="dob_month">
<option value="">Month</option>
<option value="January">January</option>
<option value="February">February</option>
</select>

<select name="dob_year">
<option value="">Year</option>
<option value="2008">2008</option>
</select>
</td>
</tr>

<tr>
<td>Gender</td>
<td>
<select name="gender">
<option value="">Select Your Gender</option>
<option value="Female">Female</option>
<option value="Male">Male</option>
</select>
</td>
</tr>

<tr>
<td></td>
<td><button type="submit">Submit</button></td>
</tr>

<tr>
<td></td>
<td><a href="login.php">Already have an account?</a></td>
</tr>

</table>
</form>

<br>
<a href="abc.php">Back to Home</a>

</body>
</html>
