<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Calculate total score
$stmt = $pdo->prepare("SELECT SUM(score) as total_score FROM quiz_scores WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_score = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->prepare("SELECT score FROM quiz_scores WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$scores = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Cyber Quest</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-gradient-to-br from-purple-900 to-indigo-800 text-white min-h-screen magic-bg">
    <nav class="bg-gray-900 p-4">
        <div class="container mx-auto flex justify-between items-center">
             <div class="text-2xl font-bold">
                <img src="./image.png" height="50"  width="200" alt="">
            </div>
            <div>
                <a href="user_index.php" class="mr-4 hover:text-purple-300">Home</a>
                <a href="logout.php" class="hover:text-purple-300">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">
        <h2 class="text-3xl font-bold mb-6 text-center">Your Profile</h2>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-md mx-auto magic-card">
            <h3 class="text-xl font-semibold mb-2">Username: <?php echo htmlspecialchars($user['username']); ?></h3>
            <p class="mb-4">Email: <?php echo htmlspecialchars($user['email']); ?></p>
            <h4 class="text-lg font-semibold mb-2">Total Score: <?php echo htmlspecialchars($total_score); ?></h4>
            <h4 class="text-lg font-semibold mb-2">Quiz Scores</h4>
            <?php if ($scores): ?>
                <ul class="list-disc list-inside">
                    <?php foreach ($scores as $score): ?>
                        <li>Score: <?php echo $score['score']; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No quiz scores yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>