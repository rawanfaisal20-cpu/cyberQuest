<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$feedback = [];
$score = 0;
$password = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $password = trim($_POST['password']);
    $length = strlen($password);

    // Checks
    $has_upper   = preg_match('/[A-Z]/', $password);
    $has_lower   = preg_match('/[a-z]/', $password);
    $has_number  = preg_match('/[0-9]/', $password);
    $has_special = preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password);

  //Improve points distribution
    // Length = 30 points
    if ($length < 8) {
        $feedback[] = "⚠️ Too short — use at least 8 characters.";
    } elseif ($length < 12) {
        $score += 15;
        $feedback[] = "ℹ️ Good length, but could be longer.";
    } else {
        $score += 30;
        $feedback[] = "✅ Strong length!";
    }

    // Capital letters = 15 points
    if ($has_upper) {
        $score += 15;
        $feedback[] = "✅ Contains uppercase letters.";
    } else {
        $feedback[] = "⚠️ Add uppercase letters (A–Z).";
    }

    // الحروف الصغيرة = 15 نقطة
    if ($has_lower) {
        $score += 15;
        $feedback[] = "✅ Contains lowercase letters.";
    } else {
        $feedback[] = "⚠️ Add lowercase letters (a–z).";
    }

    // الأرقام = 20 نقطة
    if ($has_number) {
        $score += 20;
        $feedback[] = "✅ Contains numbers.";
    } else {
        $feedback[] = "⚠️ Add at least one number.";
    }

    // الرموز = 20 نقطة
    if ($has_special) {
        $score += 20;
        $feedback[] = "✅ Contains special characters.";
    } else {
      
        $feedback[] = "⚠️ Add special characters (!, @, #, $, ...).";
    }

    // تحديد مستوى القوة
    if ($score >= 80) {
        array_unshift($feedback, "💪 Strong password!");
    } elseif ($score >= 60) {
        array_unshift($feedback, "🔒 Moderate password.");
    } else {
        array_unshift($feedback, "⚠️ Weak password!");
    }

    // تخزين السكور
    $stmt = $pdo->prepare("INSERT INTO quiz_scores (user_id, score) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $score]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Password Strength Tester - Cyber Quest</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-900 to-indigo-800 text-white min-h-screen">

<nav class="bg-gray-900 p-4">
  <div class="container mx-auto flex justify-between items-center">
    <div class="text-2xl font-bold">
      <img src="./image.png" height="50" width="200" alt="">
    </div>
    <div>
      <a href="user_index.php" class="mr-4 hover:text-purple-300">Home</a>
      <a href="logout.php" class="hover:text-purple-300">Logout</a>
    </div>
  </div>
</nav>

<div class="container mx-auto mt-8 px-4">
  <h2 class="text-3xl font-bold mb-6 text-center">Password Strength Tester</h2>
  <div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-md mx-auto">
    <p class="mb-4">Enter a password to test its strength. It should include uppercase, lowercase, numbers, and symbols.</p>

    <form method="POST" class="space-y-4">
      <div>
        <label class="block mb-1" for="password">Password</label>
        <input type="text" id="password" name="password" 
               value="<?php echo htmlspecialchars($password); ?>" 
               required class="w-full px-4 py-2 bg-gray-700 rounded">
      </div>
      <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">Test Password</button>
    </form>

    <?php if (!empty($feedback)): ?>
      <div class="mt-6 p-4 bg-gray-700 rounded">
        <div class="mb-3">
          <div class="w-full bg-gray-600 rounded-full h-4 overflow-hidden">
            <?php
              $color = 'bg-red-500';
              if ($score >= 80) $color = 'bg-green-500';
              elseif ($score >= 60) $color = 'bg-yellow-500';
            ?>
            <div class="<?php echo $color; ?> h-4" style="width: <?php echo $score; ?>%; transition: width 0.5s;"></div>
          </div>
          <p class="text-sm mt-2">Score: <?php echo $score; ?>/100</p>
        </div>

        <ul class="list-disc ml-5 space-y-1">
        <?php foreach ($feedback as $f): ?>
          <li><?php echo htmlspecialchars($f); ?></li>
        <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
