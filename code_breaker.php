<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Initialize game state
if (!isset($_SESSION['code_breaker']) || (isset($_GET['action']) && $_GET['action'] == 'reset')) {
    $_SESSION['code_breaker'] = [
        'code' => [rand(1, 6), rand(1, 6), rand(1, 6)], // 3-digit code
        'attempts' => 0,
        'max_attempts' => 10,
        'guesses' => [],
        'game_over' => false,
        'won' => false,
        'score' => 0
    ];
}

$game = &$_SESSION['code_breaker'];
$feedback = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$game['game_over']) {
    $guess = [
        (int)($_POST['digit1'] ?? 0),
        (int)($_POST['digit2'] ?? 0),
        (int)($_POST['digit3'] ?? 0)
    ];

    // Validate guess
    $valid = true;
    foreach ($guess as $digit) {
        if ($digit < 1 || $digit > 6) {
            $valid = false;
            $feedback = "All digits must be between 1 and 6.";
            break;
        }
    }

    if ($valid) {
        $game['attempts']++;
        $correct = 0;
        $present = 0;

        // Calculate feedback
        $code_copy = $game['code'];
        $guess_copy = $guess;
        // Check for correct position
        for ($i = 0; $i < 3; $i++) {
            if ($guess[$i] == $game['code'][$i]) {
                $correct++;
                $code_copy[$i] = null;
                $guess_copy[$i] = null;
            }
        }
        // Check for present but wrong position
        for ($i = 0; $i < 3; $i++) {
            if ($guess_copy[$i] !== null) {
                $key = array_search($guess_copy[$i], $code_copy);
                if ($key !== false) {
                    $present++;
                    $code_copy[$key] = null;
                }
            }
        }

        $game['guesses'][] = [
            'guess' => $guess,
            'correct' => $correct,
            'present' => $present
        ];

        // Check win condition
        if ($correct == 3) {
            $game['game_over'] = true;
            $game['won'] = true;
            $game['score'] = 100 + (($game['max_attempts'] - $game['attempts']) * 10);
            // Save score to quiz_scores
            $stmt = $pdo->prepare("INSERT INTO quiz_scores (user_id, score) VALUES (?, ?)");
            $stmt->execute([$_SESSION['user_id'], $game['score']]);
        } elseif ($game['attempts'] >= $game['max_attempts']) {
            $game['game_over'] = true;
            $game['won'] = false;
            $game['score'] = 0;
            // Save score to quiz_scores
            $stmt = $pdo->prepare("INSERT INTO quiz_scores (user_id, score) VALUES (?, ?)");
            $stmt->execute([$_SESSION['user_id'], $game['score']]);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code Breaker - Cyber Quest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-900 to-indigo-800 text-white min-h-screen">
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
        <h2 class="text-3xl font-bold mb-6 text-center">Code Breaker</h2>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-md mx-auto">
            <p class="mb-4">Guess the secret 3-digit code (each digit from 1 to 6). You have <?php echo $game['max_attempts'] - $game['attempts']; ?> attempts left.</p>
            <?php if (!$game['game_over']): ?>
                <form method="POST" class="space-y-4">
                    <div class="flex space-x-2">
                        <?php for ($i = 1; $i <= 3; $i++): ?>
                            <input type="number" name="digit<?php echo $i; ?>" min="1" max="6" required class="w-16 px-2 py-2 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600 text-center" placeholder="<?php echo $i; ?>">
                        <?php endfor; ?>
                    </div>
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">Submit Guess</button>
                </form>
                <?php if ($feedback): ?>
                    <p class="mt-4 text-red-400"><?php echo htmlspecialchars($feedback); ?></p>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-center text-2xl font-bold mb-4">
                    <?php echo $game['won'] ? 'Code Cracked!' : 'Game Over!'; ?>
                </p>
                <p class="text-center text-lg mb-4">
                    The code was: <?php echo implode('-', $game['code']); ?><br>
                    Your Score: <?php echo $game['score']; ?>
                </p>
                <a href="profile.php" class="block mt-4 w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded text-center">View Profile</a>
                <a href="code_breaker.php?action=reset" class="block mt-2 w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded text-center">Play Again</a>
            <?php endif; ?>
            <?php if (!empty($game['guesses'])): ?>
                <div class="mt-6">
                    <h3 class="text-lg font-semibold mb-2">Guess History</h3>
                    <div class="space-y-2">
                        <?php foreach ($game['guesses'] as $index => $guess): ?>
                            <div class="bg-gray-700 p-2 rounded">
                                <p>Guess <?php echo $index + 1; ?>: <?php echo implode('-', $guess['guess']); ?></p>
                                <p>Correct: <?php echo $guess['correct']; ?>, Present: <?php echo $guess['present']; ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>