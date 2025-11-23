<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle play again (reset answers and scores)
if (isset($_GET['action']) && $_GET['action'] == 'reset') {
    $stmt = $pdo->prepare("DELETE FROM user_answers WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $stmt = $pdo->prepare("DELETE FROM quiz_scores WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $_SESSION['score'] = 0; // Reset score
    header("Location: quiz.php");
    exit;
}

// Initialize answer status
$answer_status = null;

// Fetch answered question IDs for the user
$stmt = $pdo->prepare("SELECT question_id FROM user_answers WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$answered_questions = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch unanswered questions
$placeholders = empty($answered_questions) ? '0' : implode(',', array_fill(0, count($answered_questions), '?'));
$sql = "SELECT * FROM questions WHERE id NOT IN ($placeholders) ORDER BY RAND() LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute($answered_questions);
$question = $stmt->fetch();

$_SESSION['score'] = isset($_SESSION['score']) ? $_SESSION['score'] : 0;

// Get total number of questions
$total_questions_stmt = $pdo->query("SELECT COUNT(*) FROM questions");
$total_questions = (int)$total_questions_stmt->fetchColumn();

// Current question number = already answered + 1 (capped by total)
$current_question_number = (int)count($answered_questions) + 1;
if ($total_questions > 0) {
    $current_question_number = min($current_question_number, $total_questions);
}
/* ================================================================================ */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question_id = $_POST['question_id'];
    $answer = $_POST['answer'];
    
    // Verify question hasn't been answered yet
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_answers WHERE user_id = ? AND question_id = ?");
    $stmt->execute([$_SESSION['user_id'], $question_id]);
    if ($stmt->fetchColumn() == 0) {
        // Fetch the correct answer
        $stmt = $pdo->prepare("SELECT correct_answer FROM questions WHERE id = ?");
        $stmt->execute([$question_id]);
        $correct_answer = $stmt->fetchColumn();

        // Record the answer
        $stmt = $pdo->prepare("INSERT INTO user_answers (user_id, question_id, answer) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $question_id, $answer]);

        // Update score and set answer status
        if ($answer == $correct_answer) {
            $_SESSION['score'] += 10;
            $answer_status = 'correct';
        } else {
            $answer_status = 'wrong';
        }

        // Check if there are any remaining questions
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE id NOT IN (" . (empty($answered_questions) ? '0' : implode(',', array_fill(0, count($answered_questions), '?'))) . ")");
        $stmt->execute($answered_questions);
        $remaining_questions = $stmt->fetchColumn();

        // Save score if no more questions (accounting for the just-answered question)
        if ($remaining_questions <= 1) {
            $stmt = $pdo->prepare("INSERT INTO quiz_scores (user_id, score) VALUES (?, ?)");
            $stmt->execute([$_SESSION['user_id'], $_SESSION['score']]);
        }
    }

    // Redirect to refresh the page and load the next question
    header("Location: quiz.php?answer_status=" . ($answer_status ?? 'none'));
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Quiz Game - Cyber Quest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-900 to-indigo-800 text-white min-h-screen">
    <nav class="bg-gray-900 p-4">
        <div class="container mx-auto flex justify-between items-center">
             <div class="text-2xl font-bold">
                <img src="./image.png" height="50" width="200" alt="Cyber Quest Logo">
            </div>
            <div>
                <a href="user_index.php" class="mr-4 hover:text-purple-300">Home</a>
                <a href="logout.php" class="hover:text-purple-300">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">
        <h2 class="text-3xl font-bold mb-6 text-center">Quiz Game</h2>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-md mx-auto">
            <?php if ($question): ?>
                <!-- NEW: Question X of Y line -->
                <p class="text-center text-lg mb-2">
                    Question <span class="font-semibold"><?php echo $current_question_number; ?></span>
                    of <span class="font-semibold"><?php echo $total_questions; ?></span>
                </p>

                <p class="mb-4 text-center">Score: <span class="font-semibold"><?php echo $_SESSION['score']; ?></span></p>

                <h3 class="text-xl font-semibold mb-4"><?php echo htmlspecialchars($question['question']); ?></h3>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="question_id" value="<?php echo (int)$question['id']; ?>">

                    <!-- NEW: Explicit numbering for answers -->
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="radio" id="answer1" name="answer" value="1" required class="mt-1">
                      <span><?php echo htmlspecialchars($question['answer1']); ?></span>

                    </label>

                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="radio" id="answer2" name="answer" value="2" required class="mt-1">
<span><?php echo htmlspecialchars($question['answer2']); ?></span>
                    </label>

                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="radio" id="answer3" name="answer" value="3" required class="mt-1">
<span><?php echo htmlspecialchars($question['answer3']); ?></span>
                    </label>

                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">Submit Answer</button>
                </form>
            <?php else: ?>
                <!-- When quiz is completed, still show totals & final score -->
                <p class="text-center text-lg mb-2">
                    Questions Completed: <span class="font-semibold"><?php echo $total_questions; ?></span> / <span class="font-semibold"><?php echo $total_questions; ?></span>
                </p>
                <p class="text-center text-2xl font-bold mb-4">Quiz Completed!</p>
                <p class="text-center text-lg mb-4">Your Final Score: <span class="font-semibold"><?php echo $_SESSION['score']; ?></span></p>
                <a href="profile.php" class="block mt-4 w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded text-center">View Profile</a>
                <a href="quiz.php?action=reset" class="block mt-2 w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded text-center">Play Again</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Audio elements for correct and wrong answers -->
    <audio id="correctSound" src="./sound/correcto-100-mexicanos-dijeron.mp3"></audio>
    <audio id="wrongSound" src="./sound/buzzer-error.mp3"></audio>

    <!-- JavaScript to play sound based on answer status -->
    <script>
        const answerStatus = '<?php echo isset($_GET['answer_status']) ? $_GET['answer_status'] : 'none'; ?>';
        if (answerStatus === 'correct') {
            document.getElementById('correctSound').play();
        } else if (answerStatus === 'wrong') {
            document.getElementById('wrongSound').play();
        }
    </script>
</body>
</html>
