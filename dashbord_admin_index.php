<?php
require 'config.php';

// SQL to calculate scores
$sql = "
SELECT
    u.id AS user_id,
    u.username,
    u.email,
    COALESCE(SUM(CASE WHEN ua.answer = q.correct_answer THEN 1 ELSE 0 END), 0) AS total_score,
    COALESCE(COUNT(ua.id), 0) AS attempts
FROM users u
LEFT JOIN user_answers ua ON ua.user_id = u.id
LEFT JOIN questions q ON q.id = ua.question_id
GROUP BY u.id, u.username, u.email
";

$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sort by score (descending)
usort($users, function($a, $b) {
    return $b['total_score'] <=> $a['total_score'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cyber Quest - Admin Dashboard </title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-900 to-indigo-800 min-h-screen text-white">

  <!-- Navbar -->
  <nav class="bg-gray-900 p-4">
    <div class="container mx-auto flex justify-between items-center">
      <div class="flex items-center gap-3">
       <img src="./image.png" height="50"  width="200" alt="">
        <h1 class="text-xl font-bold"> Admin Dashboard</h1>
      </div>
      <a href="admin_index.php" class="hover:text-purple-300">Home</a>
    </div>
  </nav>

  <main class="container mx-auto mt-8 px-4">
    <section class="bg-gray-800 p-6 rounded-lg shadow-lg">
      <h2 class="text-2xl font-semibold mb-4">User Scores</h2>
      <p class="text-purple-200 mb-6 text-sm">
        This page shows each user’s correct answers, attempts, and overall score.
      </p>

      <div class="overflow-x-auto">
        <table class="w-full text-left">
          <thead>
            <tr class="bg-gray-700 text-sm">
              <th class="p-3">#</th>
              <th class="p-3">Username</th>
              <th class="p-3">Email</th>
              <th class="p-3">Correct Answers</th>
              <th class="p-3">Attempts</th>
              <th class="p-3">Success Rate</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($users)): ?>
              <?php foreach ($users as $i => $u): 
                $percent = $u['attempts'] > 0 ? round(($u['total_score'] / $u['attempts']) * 100) : 0;
              ?>
              <tr class="border-b border-gray-700 hover:bg-gray-700/40">
                <td class="p-3"><?= $i + 1 ?></td>
                <td class="p-3"><?= htmlspecialchars($u['username']) ?></td>
                <td class="p-3 text-purple-200"><?= htmlspecialchars($u['email']) ?></td>
                <td class="p-3"><?= $u['total_score'] ?></td>
                <td class="p-3"><?= $u['attempts'] ?></td>
                <td class="p-3"><?= $percent ?>%</td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="p-4 text-center text-purple-200">No users or scores yet.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
