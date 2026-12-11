<?php
require_once __DIR__ . '/db.php';

$articles = [];
if ($pdo !== null) {
    try {
        $stmt = $pdo->query('SELECT * FROM articles ORDER BY published_at DESC, id DESC');
        $articles = $stmt->fetchAll();
    } catch (PDOException $e) {
        $articles = [];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>TechNews</title>
</head>
<body>
    <table>
        <tr>
            <td><h1>TECHNEWS</h1></td>
            <td>
                <a href="subscribe.php">
                    <button type="button">SUBSCRIBE</button>
                </a>
            </td>
            <td>
                <a href="login.php">
                    <button type="button">LOGIN</button>
                </a>
            </td>
            <td><button type="button">eBooks</button></td>
            <td>
                <a href="search.php">
                    <button type="button">SEARCH</button>
                </a>
            </td>
        </tr>
        <tr><td colspan="5"><hr></td></tr>
        <tr>
            <td colspan="5">
                SCI-TECH / SCIENCE / TECHNOLOGY / HEALTH / GADGETS
            </td>
        </tr>
        <tr><td colspan="5"><hr></td></tr>
    </table>

    <hr>

    <table>
        <tr>
            <td><h3>HEADLINE</h3></td>
        </tr>
    </table>

    <table border="1" width="100%">
        <tr>
            <td width="20%">
                <img src="https://cloudfront-us-east-2.images.arcpublishing.com/reuters/LGAM2WZ2NRL5PONLNMX6P7XCPI.jpg" width="300" height="250" alt="ChatGPT">
            </td>
            <td>
                <h6>19 September 2026</h6>

                <h4>ChatGPT</h4>

                <p>
                    OpenAI Admits AI Digital Rules and Declares Independence
                </p>
                <p>
                    ChatGPT continues to bring new developments in
                    artificial intelligence and technology.
                </p>

                <a href="rm.php">
                    <button type="button">READ MORE</button>
                </a>
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td><h3>Recomendations</h3></td>
        </tr>
    </table>

    <table border="1" width="100%">
        <tr>
            <td>
                <img src="https://img.magnific.com/premium-photo/ai-technology-background-images-man-typing-laptop-artificial-intelligence_1037362-4309.jpg?w=2000" width="200" height="120" alt="Latest Technology News">

                <h3>Latest Technology News</h3>

                <p>
                    Discover the latest updates from the world
                    of technology.
                </p>

                <a href="post.php?category=Technology">
                    <button type="button">READ MORE</button>
                </a>
            </td>

            <td>
                <img src="https://www.gadgetinsiders.com/wp-content/uploads/2025/03/Apples-First-Foldable-iPhone-Could-Launch-by-2026-%E2%80%93-Heres-What-We-Know-So-Far-About-the-2500-Device1.webp" width="200" height="120" alt="New iphone Launch">

                <h3>New iphone Launch</h3>

                <p>
                    Latest iphone, features and technology
                    updates.
                </p>

                <a href="post.php?category=Gadgets">
                    <button type="button">READ MORE</button>
                </a>
            </td>

            <td>
                <img src="https://cdn.sologo.ai/2025/0218/20250218064710744.jpg" width="200" height="120" alt="Artificial Intelligence">

                <h3>Artificial Intelligence</h3>

                <p>
                    Explore the latest developments in AI.
                </p>

                <a href="rm.php">
                    <button type="button">READ MORE</button>
                </a>
            </td>
        </tr>
    </table>

    <h2>MORE NEWS</h2>

    <?php if (!empty($articles)): ?>
        <table border="1" width="70%">
            <?php foreach (array_chunk($articles, 2) as $row): ?>
                <tr>
                    <?php foreach ($row as $article): ?>
                        <td>
                            <h3><?php echo e($article['title']); ?></h3>
                            <p><?php echo nl2br(e($article['description'])); ?></p>
                            <a href="rm.php?id=<?php echo (int) $article['id']; ?>">
                                <button type="button">READ MORE</button>
                            </a>
                        </td>
                    <?php endforeach; ?>
                    <?php if (count($row) === 1): ?>
                        <td></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <table border="1" width="70%">
            <tr>
                <td>
                    <h3>Google Announces New AI Features</h3>
                    <p>
                        Google introduces new artificial intelligence
                        features for users.
                    </p>
                    <a href="rm.php"><button type="button">READ MORE</button></a>
                </td>

                <td>
                    <h3>New Laptop Technology</h3>
                    <p>
                        New generation laptops bring improved
                        performance and battery life.
                    </p>
                    <a href="rm.php"><button type="button">READ MORE</button></a>
                </td>
            </tr>

            <tr>
                <td>
                    <h3>Cybersecurity Updates</h3>
                    <p>
                        Important cybersecurity developments and
                        technology news.
                    </p>
                    <a href="rm.php"><button type="button">READ MORE</button></a>
                </td>

                <td>
                    <h3>Future of Robotics</h3>
                    <p>
                        Robotics continues to change industries
                        around the world.
                    </p>
                    <a href="rm.php"><button type="button">READ MORE</button></a>
                </td>
            </tr>
        </table>
    <?php endif; ?>

    <br>
    <hr>

    <!-- FOOTER / BOTTOM NAVIGATION -->
    <table width="70%">
        <tr>
            <td>
                <a href="abc.php">
                    <b>HOME</b>
                </a>
            </td>

            <td>
                <a href="post.php">
                    <b>NOTIFICATION</b>
                </a>
            </td>

            <td>
                <a href="post.php">
                    <b>POST</b>
                </a>
            </td>

            <td>
                <a href="search.php">
                    <b>EXPLORE</b>
                </a>
            </td>

            <td>
                <a href="profile.php">
                    <b>PROFILE</b>
                </a>
            </td>
        </tr>
    </table>
</body>
</html>
