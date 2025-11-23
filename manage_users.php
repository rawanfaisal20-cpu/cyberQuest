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

// Handle update user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
    $id = $_POST['id'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    // Prevent updating the current admin to non-admin
    if ($id == $_SESSION['user_id'] && $is_admin == 0) {
        $error = "You cannot remove your own admin status.";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, is_admin = ? WHERE id = ?");
        $stmt->execute([$username, $email, $is_admin, $id]);
        header("Location: manage_users.php");
        exit;
    }
}

// Handle delete user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id = $_POST['id'];
    // Prevent deleting the current admin
    if ($id == $_SESSION['user_id']) {
        $error = "You cannot delete your own account.";
    } else {
        // Delete user-related data
        $stmt = $pdo->prepare("DELETE FROM user_answers WHERE user_id = ?");
        $stmt->execute([$id]);
        $stmt = $pdo->prepare("DELETE FROM quiz_scores WHERE user_id = ?");
        $stmt->execute([$id]);
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manage_users.php");
        exit;
    }
}

// Fetch all users
$stmt = $pdo->prepare("SELECT id, username, email, is_admin FROM users");
$stmt->execute();
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Cyber Quest</title>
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
        <h2 class="text-3xl font-bold mb-6 text-center">Manage Users</h2>
        <?php if (isset($error)): ?>
            <p class="text-center text-red-400 mb-4"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
            <h3 class="text-xl font-semibold mb-4">User List</h3>
            <?php if ($users): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-700">
                                <th class="p-3">Username</th>
                                <th class="p-3">Email</th>
                                <th class="p-3">Admin Status</th>
                                <th class="p-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr class="border-b border-gray-700">
                                    <td class="p-3">
                                        <form method="POST" id="updateForm_<?php echo $user['id']; ?>">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required class="w-full px-2 py-1 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                                        </form>
                                    </td>
                                    <td class="p-3">
                                        <input form="updateForm_<?php echo $user['id']; ?>" type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required class="w-full px-2 py-1 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600">
                                    </td>
                                    <td class="p-3">
                                        <input form="updateForm_<?php echo $user['id']; ?>" type="checkbox" name="is_admin" <?php echo $user['is_admin'] ? 'checked' : ''; ?> class="h-5 w-5 text-purple-600 bg-gray-700 rounded focus:ring-purple-600">
                                    </td>
                                    <td class="p-3 flex space-x-2">
                                        <button type="submit" form="updateForm_<?php echo $user['id']; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Update</button>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No users available.</p>
            <?php endif; ?>
        </div>
        <div class="text-center mt-8">
            <a href="admin_index.php" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">Back to Admin Home</a>
        </div>
    </div>
</body>
</html>