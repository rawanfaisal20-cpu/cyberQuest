<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
// Calculate total score from all games
$stmt = $pdo->prepare("SELECT SUM(score) as total_score FROM quiz_scores WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_score = $stmt->fetchColumn() ?: 0;

// Record a -10 score penalty in quiz_scores
$stmt = $pdo->prepare("INSERT INTO quiz_scores (user_id, score) VALUES (?, ?)");
$stmt->execute([$_SESSION['user_id'], -10]);

// Recalculate total score for display
$stmt = $pdo->prepare("SELECT SUM(score) as total_score FROM quiz_scores WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$new_total_score = $stmt->fetchColumn() ?: 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>You Lost! - Cyber Quest</title>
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
        <h2 class="text-3xl font-bold mb-6 text-center">You Fell for the Trap!</h2>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-md mx-auto text-center magic-card">
            <p class="text-xl mb-4">Oh no! You clicked the deceptive link and lost 10 points!</p>
            <p class="mb-4">Previous Total Score: <?php echo $total_score; ?><br>New Total Score: <?php echo $new_total_score; ?></p>
            <a href="user_index.php" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded magic-button">Back to Home</a>
        </div>
    </div>
</body>
</html>