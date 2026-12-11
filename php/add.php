<?php
require_once __DIR__ . '/db.php';

$message = '';
$title = '';
$content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {
        $message = 'Please enter both title and content.';
    } elseif ($pdo === null) {
        $message = $dbError;
    } else {
        $stmt = $pdo->prepare('INSERT INTO articles (title, category, description, author) VALUES (?, ?, ?, ?)');
        $stmt->execute([$title, 'Technology', $content, 'TechNews']);
        header('Location: post.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Post - TechNews</title>
</head>
<body>

<h1>TECHNEWS</h1>
<h2>Add New Post</h2>

<?php if ($message !== ''): ?>
    <p><b><?php echo e($message); ?></b></p>
<?php endif; ?>

<form action="add.php" method="post">

    Title:
    <input type="text" name="title" value="<?php echo e($title); ?>" required>
    <br><br>

    Content:
    <textarea name="content" required><?php echo e($content); ?></textarea>
    <br><br>

    <button type="submit">SUBMIT</button>

</form>

<br>
<a href="post.php">Back to Posts</a>
<br>
<a href="abc.php">Back to Home</a>

</body>
</html>
