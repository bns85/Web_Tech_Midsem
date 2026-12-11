<?php
require_once __DIR__ . '/db.php';

$selectedCategory = $_GET['category'] ?? 'All';
$allowedCategories = ['All', 'Science', 'Technology', 'Health', 'Gadgets'];
if (!in_array($selectedCategory, $allowedCategories, true)) {
    $selectedCategory = 'All';
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id']) && $pdo !== null) {
    $deleteId = (int) $_POST['delete_id'];
    $stmt = $pdo->prepare('DELETE FROM articles WHERE id = ?');
    if ($stmt->execute([$deleteId])) {
        $message = 'Post deleted successfully.';
    }
}

$posts = [];
if ($pdo !== null) {
    try {
        if ($selectedCategory === 'All') {
            $stmt = $pdo->query('SELECT id, title, category FROM articles ORDER BY id DESC');
            $posts = $stmt->fetchAll();
        } else {
            $stmt = $pdo->prepare('SELECT id, title, category FROM articles WHERE category = ? ORDER BY id DESC');
            $stmt->execute([$selectedCategory]);
            $posts = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        $posts = [];
    }
}

$fallbackPosts = [
    ['id' => 1, 'title' => 'OpenAI Announces New AI Technology'],
    ['id' => 2, 'title' => 'iPhone 18 Pro Launch'],
    ['id' => 3, 'title' => 'Latest Cybersecurity Updates'],
    ['id' => 4, 'title' => 'Future of Robotics and Artificial Intelligence'],
    ['id' => 5, 'title' => 'Google Introduces New AI Features'],
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>TechNews - Posts</title>
</head>
<body>

<table width="100%">
    <tr>
        <td><h1>TECHNEWS</h1></td>
        <td><a href="subscribe.php"><button type="button">SUBSCRIBE</button></a></td>
        <td><a href="login.php"><button type="button">LOGIN</button></a></td>
        <td><button type="button">eBooks</button></td>
        <td><a href="search.php"><button type="button">SEARCH</button></a></td>
    </tr>

    <tr>
        <td colspan="5">
            <hr>
            <b>SCI-TECH / SCIENCE / TECHNOLOGY / HEALTH / GADGETS</b>
            <hr>
        </td>
    </tr>
</table>

<h2>POSTS</h2>

<?php if ($message !== ''): ?>
    <p><b><?php echo e($message); ?></b></p>
<?php endif; ?>

<?php if ($dbError !== ''): ?>
    <p><?php echo e($dbError); ?></p>
<?php endif; ?>

<form method="get" action="post.php">
    <b>Filter:</b>
    <select name="category">
        <?php foreach ($allowedCategories as $cat): ?>
            <option value="<?php echo e($cat); ?>" <?php echo $selectedCategory === $cat ? 'selected' : ''; ?>>
                <?php echo e($cat); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">APPLY</button>
    <a href="add.php"><button type="button">+ ADD</button></a>
</form>

<br>

<table border="1" width="100%">
    <tr>
        <th>Sl No</th>
        <th>Title</th>
        <th>Actions</th>
    </tr>

    <?php
    $rows = !empty($posts) ? $posts : ($pdo === null ? $fallbackPosts : []);
    $slNo = 1;
    ?>

    <?php if (!empty($rows)): ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo $slNo++; ?></td>
                <td><?php echo e($row['title']); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo (int) $row['id']; ?>"><button type="button">EDIT</button></a>
                    <?php if ($pdo !== null): ?>
                        <form method="post" action="post.php" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo (int) $row['id']; ?>">
                            <button type="submit">DELETE</button>
                        </form>
                    <?php else: ?>
                        <button type="button">DELETE</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">No posts found.</td>
        </tr>
    <?php endif; ?>
</table>

<br><br>
<hr>

<table width="100%">
    <tr>
        <td><a href="abc.php">HOME</a></td>
        <td><a href="post.php">NOTIFICATION</a></td>
        <td><a href="post.php">POST</a></td>
        <td>
            <a href="search.php">
                <b>EXPLORE</b>
            </a>
        </td>
        <td><a href="profile.php">PROFILE</a></td>
    </tr>
</table>

</body>
</html>
