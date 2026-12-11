<?php
require_once __DIR__ . '/db.php';

$article = null;
$id = (int) ($_GET['id'] ?? 0);

if ($pdo !== null && $id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM articles WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $article = $stmt->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $article ? e($article['title']) : 'ChatGPT'; ?> - TechNews</title>
</head>
<body>

    <h1>TECHNEWS</h1>
    <hr>

    <a href="abc.php">HOME</a> |
    <a href="post.php?category=Technology">TECHNOLOGY</a> |
    <a href="post.php?category=Science">AI</a>

    <hr>

    <?php if ($article): ?>
        <h2><?php echo e($article['title']); ?></h2>
        <h4><?php echo e($article['published_at']); ?></h4>

        <?php if (!empty($article['image'])): ?>
            <img src="<?php echo e($article['image']); ?>" width="400" alt="<?php echo e($article['title']); ?>">
        <?php endif; ?>

        <h3><?php echo e($article['category']); ?></h3>

        <p><?php echo nl2br(e($article['description'])); ?></p>

        <p><b>Author:</b> <?php echo e($article['author']); ?></p>
    <?php else: ?>
        <h2>ChatGPT</h2>
        <h4>19 September 2026</h4>

        <img src="https://cloudfront-us-east-2.images.arcpublishing.com/reuters/LGAM2WZ2NRL5PONLNMX6P7XCPI.jpg"
             width="400" alt="ChatGPT and Artificial Intelligence">

        <h3>OpenAI and the Future of Artificial Intelligence</h3>

        <p>
            ChatGPT is an artificial intelligence chatbot developed by OpenAI.
            It helps users answer questions, write content, understand difficult
            topics, generate ideas and solve problems.
        </p>

        <p>
            AI technology is developing rapidly and is being used in education,
            healthcare, software development, research and many other fields.
            ChatGPT can support students and professionals in their daily work.
        </p>

        <p>
            As AI continues to grow, responsible use, data privacy and accurate
            information remain important considerations.
        </p>

        <h3>Key Highlights</h3>
        <ul>
            <li>Helps users understand different topics.</li>
            <li>Supports writing and coding tasks.</li>
            <li>Can assist with learning and research.</li>
            <li>AI-generated information should be checked for accuracy.</li>
        </ul>
    <?php endif; ?>

    <hr>
    <a href="abc.php">Back to Home</a>

</body>
</html>
