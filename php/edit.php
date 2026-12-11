<?php
require_once __DIR__ . '/db.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$title = '';
$content = '';
$message = '';

if ($pdo !== null && $id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare('SELECT id, title, description FROM articles WHERE id = ?');
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    if ($article) {
        $title = $article['title'];
        $content = $article['description'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '') {
        $message = 'Title is required.';
    } elseif ($pdo === null) {
        $message = $dbError;
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE articles SET title = ?, description = ? WHERE id = ?');
        $stmt->execute([$title, $content, $id]);
        header('Location: post.php');
        exit;
    } else {
        $message = 'No post selected to update.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Post - TechNews</title>
</head>
<body>

<h1>TECHNEWS</h1>

<h2>Edit Post</h2>

<?php if ($message !== ''): ?>
    <p><b><?php echo e($message); ?></b></p>
<?php endif; ?>

<form action="edit.php" method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <label>Title:</label>
    <input type="text" name="title"
           value="<?php echo e($title); ?>"
           placeholder="Enter new title" required>

    <br><br>

    <label>Content:</label>
    <textarea name="content"
              placeholder="Enter content"><?php echo e($content); ?></textarea>

    <br><br>

    <input type="submit" value="SAVE">

</form>

<br>

<a href="post.php">Back to Posts</a>

<br><br>

<a href="abc.php">Back to Home</a>

</body>
</html>
