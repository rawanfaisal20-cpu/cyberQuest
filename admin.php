<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user['is_admin']) {
    header("Location: index.php");
    exit;
}

// Handle add question
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $question = $_POST['question'];
    $answer1 = $_POST['answer1'];
    $answer2 = $_POST['answer2'];
    $answer3 = $_POST['answer3'];
    $correct_answer = $_POST['correct_answer'];

    $stmt = $pdo->prepare("INSERT INTO questions (question, answer1, answer2, answer3, correct_answer) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$question, $answer1, $answer2, $answer3, $correct_answer]);
    header("Location: admin.php");
    exit;
}

// Handle edit question
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['id'];
    $question = $_POST['question'];
    $answer1 = $_POST['answer1'];
    $answer2 = $_POST['answer2'];
    $answer3 = $_POST['answer3'];
    $correct_answer = $_POST['correct_answer'];

    $stmt = $pdo->prepare("UPDATE questions SET question = ?, answer1 = ?, answer2 = ?, answer3 = ?, correct_answer = ? WHERE id = ?");
    $stmt->execute([$question, $answer1, $answer2, $answer3, $correct_answer, $id]);
    header("Location: admin.php");
    exit;
}

// Handle delete question
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit;
}

// Fetch all questions
$stmt = $pdo->prepare("SELECT * FROM questions");
$stmt->execute();
$questions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - cyber Games</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-900 to-indigo-800 text-white min-h-screen">
    <nav class="bg-gray-900 p-4">
        <div class="container mx-auto flex justify-between items-center">
             <div class="text-2xl font-bold">
                <img src="./image.png" height="50"  width="200" alt="">
            </div>
            <div>
                <a href="admin_index.php" class="mr-4 hover:text-purple-300">Home</a>
                <a href="logout.php" class="hover:text-purple-300">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">
        <h2 class="text-3xl font-bold mb-6 text-center">Admin Dashboard</h2>

        <!-- Add Question Button -->
        <div class="mb-8 text-center">
            <button onclick="document.getElementById('addQuestionModal').classList.remove('hidden')" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">Add New Question</button>
        </div>

        <!-- Add Question Modal -->
        <div id="addQuestionModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-full max-w-md">
                <h3 class="text-xl font-semibold mb-4">Add New Question</h3>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="add">
                    <div>
                        <label class="block mb-1" for="question">Question</label>
                        <input type="text" id="question" name="question" required class="w-full px-4 py-2 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                    </div>
                    <div>
                        <label class="block mb-1" for="answer1">Answer 1</label>
                        <input type="text" id="answer1" name="answer1" required class="w-full px-4 py-2 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                    </div>
                    <div>
                        <label class="block mb-1" for="answer2">Answer 2</label>
                        <input type="text" id="answer2" name="answer2" required class="w-full px-4 py-2 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                    </div>
                    <div>
                        <label class="block mb-1" for="answer3">Answer 3</label>
                        <input type="text" id="answer3" name="answer3" required class="w-full px-4 py-2 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                    </div>
                    <div>
                        <label class="block mb-1" for="correct_answer">Correct Answer (1, 2, or 3)</label>
                        <input type="number" id="correct_answer" name="correct_answer" min="1" max="3" required class="w-full px-4 py-2 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                    </div>
                    <div class="flex space-x-4">
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">Add Question</button>
                        <button type="button" onclick="document.getElementById('addQuestionModal').classList.add('hidden')" class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Questions Table -->
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
            <h3 class="text-xl font-semibold mb-4">Manage Questions</h3>
            <?php if ($questions): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-700">
                                <th class="p-3">Question</th>
                                <th class="p-3">Answer 1</th>
                                <th class="p-3">Answer 2</th>
                                <th class="p-3">Answer 3</th>
                                <th class="p-3">Correct Answer</th>
                                <th class="p-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($questions as $question): ?>
                                <tr class="border-b border-gray-700">
                                    <td class="p-3">
                                        <form method="POST" id="editForm_<?php echo $question['id']; ?>">
                                            <input type="hidden" name="action" value="edit">
                                            <input type="hidden" name="id" value="<?php echo $question['id']; ?>">
                                            <input type="text" name="question" value="<?php echo htmlspecialchars($question['question']); ?>" required class="w-full px-2 py-1 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                                        </form>
                                    </td>
                                    <td class="p-3">
                                        <input form="editForm_<?php echo $question['id']; ?>" type="text" name="answer1" value="<?php echo htmlspecialchars($question['answer1']); ?>" required class="w-full px-2 py-1 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                                    </td>
                                    <td class="p-3">
                                        <input form="editForm_<?php echo $question['id']; ?>" type="text" name="answer2" value="<?php echo htmlspecialchars($question['answer2']); ?>" required class="w-full px-2 py-1 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                                    </td>
                                    <td class="p-3">
                                        <input form="editForm_<?php echo $question['id']; ?>" type="text" name="answer3" value="<?php echo htmlspecialchars($question['answer3']); ?>" required class="w-full px-2 py-1 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                                    </td>
                                    <td class="p-3">
                                        <input form="editForm_<?php echo $question['id']; ?>" type="number" name="correct_answer" value="<?php echo $question['correct_answer']; ?>" min="1" max="3" required class="w-full px-2 py-1 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                                    </td>
                                    <td class="p-3 flex space-x-2">
                                        <button type="submit" form="editForm_<?php echo $question['id']; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Update</button>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $question['id']; ?>">
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No questions available.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>