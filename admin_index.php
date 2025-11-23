<?php
session_start();
require 'config.php';

// Check if user is logged in and is admin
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home - Cyber Quest</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-900 to-indigo-800 text-white min-h-screen">
    <nav class="bg-gray-900 p-4">
        <div class="container mx-auto flex justify-between items-center">
             <div class="text-2xl font-bold">
                <img src="./image.png" height="50"  width="200" alt="">
            </div>
            <div>
                <a href="dashbord_admin_index.php" class="mr-4 hover:text-purple-300">Admin Dashboard</a>
                <a href="logout.php" class="hover:text-purple-300">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-8 px-4">
        <h2 class="text-3xl font-bold mb-6 text-center">Admin Home</h2>
        <p class="text-center mb-6">Welcome, Admin! Manage the quiz questions or play any of our games below.</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <h3 class="text-xl font-semibold mb-2">Quiz Game</h3>
                <p class="mb-4">Manage quiz game!</p>
                <a href="admin.php" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">manage</a>
            </div>
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <h3 class="text-xl font-semibold mb-2">Users</h3>
                <p class="mb-4">Manage Users!</p>
                <a href="manage_users.php" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">manage</a>
            </div>

              <div class="bg-gray-800 p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                <h3 class="text-xl font-semibold mb-2">Send Message Phishing</h3>
                <p class="mb-4">Send Messages for users user!</p>
                <a href="./send_message.php" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">manage</a>
            </div>
        
        </div>
        <div class="text-center mt-8">
            <a href="dashbord_admin_index.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Go to Admin Dashboard</a>
        </div>
    </div>
</body>
</html>