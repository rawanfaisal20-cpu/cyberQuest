<?php
session_start();
require 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cyber Quest - Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-900 to-indigo-800 text-white min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-gray-900 p-4">
    <div class="container mx-auto flex justify-between items-center">
      <div class="text-2xl font-bold">
        Cyber Quest
      </div>
      <div>
        <?php if ($isLoggedIn): ?>
          <a href="logout.php" class="hover:text-purple-300">Logout</a>
        <?php else: ?>
          <a href="login.php" class="mr-4 hover:text-purple-300">Login</a>
          <a href="signup.php" class="hover:text-purple-300">Sign Up</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="flex-1 flex flex-col items-center justify-center text-center px-6">
    <h1 class="text-4xl font-bold mb-6">Welcome to Cyber Quest 🎮</h1>
    <p class="text-lg max-w-2xl mb-8">
      Cyber Quest is an interactive platform that combines fun and learning.  
      Our mission is to raise cybersecurity awareness through quizzes,  
      challenges, and engaging mini-games that test your skills and knowledge.  
      Join us today and start your journey in a gamified world of cyber awareness!
    </p>

    <!-- Medium Icon -->
    <a href="signup.php" class="block">
      <img src="image2.jpeg" alt="Join Cyber Quest"
           class="w-48 h-48 object-cover rounded-full border-4 border-purple-500 shadow-lg hover:scale-110 transition">
    </a>

    <!-- Button -->
    <a href="signup.php" class="mt-6 bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-full text-lg font-semibold shadow-lg transition">
      Join Now
    </a>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900 text-center py-4">
    <p>&copy; <?php echo date("Y"); ?> Cyber Quest - All Rights Reserved</p>
  </footer>

</body>
</html>
