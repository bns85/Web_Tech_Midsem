<?php
require_once __DIR__ . '/db.php';

$query = trim($_GET['q'] ?? '');
$results = [];

if ($query !== '' && $pdo !== null) {
    $like = '%' . $query . '%';
    $stmt = $pdo->prepare('SELECT id, title, category, description FROM articles WHERE title LIKE ? OR description LIKE ? ORDER BY published_at DESC');
    $stmt->execute([$like, $like]);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Search - TechNews</title>
</head>
<body>

    <h1>TECHNEWS</h1>
    <hr>

    <h2>Search News</h2>

    <form action="search.php" method="get">
        <input type="text" name="q"
               value="<?php echo e($query); ?>"
               placeholder="Search for news..."
               required>

        <button type="submit">SEARCH</button>
    </form>

    <?php if ($query !== ''): ?>
        <h3>Search Results for "<?php echo e($query); ?>"</h3>
        <?php if (!empty($results)): ?>
            <ul>
                <?php foreach ($results as $item): ?>
                    <li>
                        <a href="rm.php?id=<?php echo (int) $item['id']; ?>">
                            <?php echo e($item['title']); ?>
                        </a>
                        (<?php echo e($item['category']); ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No matching articles found.</p>
        <?php endif; ?>
    <?php endif; ?>

    <h3>Popular Topics</h3>

    <ul>
        <li><a href="rm.php">ChatGPT</a></li>
        <li><a href="post.php?category=Technology">Technology</a></li>
        <li><a href="post.php?category=Gadgets">iPhone</a></li>
        <li><a href="search.php?q=AI">Artificial Intelligence</a></li>
        <li><a href="search.php?q=Cybersecurity">Cybersecurity</a></li>
    </ul>

    <hr>

    <a href="abc.php">Back to Home</a>

</body>
</html>
