
<?php
session_start();
require 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$user = null;
$total_score = 0;
if ($isLoggedIn) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    // Calculate total score
    $stmt = $pdo->prepare("SELECT SUM(score) as total_score FROM quiz_scores WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $total_score = $stmt->fetchColumn() ?: 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Quest</title>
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
                <?php if ($isLoggedIn): ?>
                     <?php if (!$user['is_admin']): ?>
                    <a href="profile.php" class="mr-4 hover:text-purple-300">Profile</a>
                     <?php endif; ?>
                    <?php if ($user['is_admin']): ?>
                        <a href="admin.php" class="mr-4 hover:text-purple-300">Admin Dashboard</a>
                    <?php endif; ?>
                    <a href="index.php" class="hover:text-purple-300">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="mr-4 hover:text-purple-300">Login</a>
                    <a href="signup.php" class="hover:text-purple-300">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">
        <h2 class="text-3xl font-bold mb-6 text-center">Welcome to Cyber Quest 🎮</h2>
        <?php if ($isLoggedIn): ?>
            <p class="text-center mb-6 text-lg">Your Total Score: <?php echo htmlspecialchars($total_score); ?></p>
        <?php endif; ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:shadow-xl transition magic-card">
                <h3 class="text-xl font-semibold mb-2">Quiz Game</h3>
                <p class="mb-4">Test your knowledge with our exciting quiz game!</p>
                <a href="quiz.php" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded magic-button">Play Now</a>
            </div>
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:shadow-xl transition magic-card">
                <h3 class="text-xl font-semibold mb-2">Password Strength Tester</h3>
                <p class="mb-4">Check how strong your password is!</p>
                <a href="password_game.php" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded magic-button">Play Now</a>
            </div>
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:shadow-xl transition magic-card">
                <h3 class="text-xl font-semibold mb-2">Code Breaker</h3>
                <p class="mb-4">Crack the secret code in this logic puzzle!</p>
                <a href="code_breaker.php" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded magic-button">Play Now</a>
            </div>
        </div>
    </div>
</body>
</html>
