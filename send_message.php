<?php
require './vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// تحقق من صلاحية الأدمن
$stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user || !$user['is_admin']) {
    header("Location: index.php");
    exit;
}

// الرسالة الافتراضية
$default_subject = "Unlock a Secret Game on Cyber Quest!";
$default_body = "Hey there, Cyber Quest!\n\nWe've just unlocked a secret game with a huge reward! Click the link below to play now and claim your prize!\n\nhttp://localhost:3001/trap.php\n\nDon't miss out!\n- Cyber Quest Team";

$status = '';
$success = true;

// اجلب قائمة المستخدمين للواجهة
try {
    $stmt = $pdo->query("SELECT id, username, email FROM users ORDER BY id DESC");
    $all_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $all_users = [];
    $status = "Failed to load users: " . $e->getMessage();
}

// معالجة الإرسال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? $default_subject);
    $body = trim($_POST['body'] ?? $default_body);

    // قائمة المستقبلين المختارين من الفورم (إيميلات)
    $selectedRecipients = isset($_POST['recipients']) && is_array($_POST['recipients'])
        ? array_map('trim', $_POST['recipients'])
        : [];

    // إذا ما تم اختيار أحد، نرسل للجميع (تقدرين تلزمين الاختيار بإلغاء هذا الفرع)
    if (empty($selectedRecipients)) {
        $selectedRecipients = array_map(function($u){ return $u['email']; }, $all_users);
    }

    $emails = [];
    foreach ($selectedRecipients as $email) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emails[$email] = true;
        } else {
            $success = false;
            $status .= "Invalid email skipped: {$email}\n";
        }
    }
    $emails = array_keys($emails);

    if (empty($emails)) {
        $success = false;
        if ($status === '') $status = "No valid recipients selected.";
    } else {
        //  PHPMailer
        $mail = new PHPMailer(true);
        try {
          
            //  Gmail SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'questcyber9@gmail.com';      
            $mail->Password = 'fkua fogm gfcu zewp';        // App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->AuthType = 'LOGIN'; 

            $mail->setFrom('questcyber9@gmail.com', 'Cyber Quest');
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->isHTML(false); // نص عادي

          
            $batch_size = 50;
            $batches = array_chunk($emails, $batch_size);

            foreach ($batches as $batch) {
                $mail->clearAllRecipients(); // مهم قبل كل دفعة
           

                foreach ($batch as $email) {
                    $mail->addBCC($email);
                }

                try {
                    $mail->send();
                } catch (Exception $e) {
                    $success = false;
                    $status .= "Failed to send a batch: {$e->getMessage()}\n";
                }

                // مهلة بسيطة لتجنب حدود الإرسال
                usleep(400000); // 0.4 ثانية
            }

            if ($success && $status === '') {
                $status = "Emails sent successfully to selected recipients!";
            } elseif ($status === '') {
                $status = "Failed to send emails to some or all recipients.";
            }
        } catch (Exception $e) {
            $success = false;
            $status .= "Email setup failed: {$e->getMessage()}";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Send Message to Users - Cyber Quest</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-900 to-indigo-800 text-white min-h-screen">
  <nav class="bg-gray-900 p-4">
    <div class="container mx-auto flex justify-between items-center">
      <div class="text-2xl font-bold">
        <img src="./image.png" height="50" width="200" alt="Cyber Quest Logo">
      </div>
      <div>
        <a href="admin_index.php" class="mr-4 hover:text-purple-300">Home</a>
        <a href="admin.php" class="mr-4 hover:text-purple-300">Manage Questions</a>
        <a href="manage_users.php" class="mr-4 hover:text-purple-300">Manage Users</a>
        <a href="logout.php" class="hover:text-purple-300">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container mx-auto mt-8 px-4">
    <h2 class="text-3xl font-bold mb-6 text-center">Send Message to Users </h2>

    <div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-5xl mx-auto">
      <p class="mb-4 text-sm text-purple-200">
        Choose recipients from the list below (default message is a deceptive challenge to your trap page).
      </p>

      <?php if (!empty($status)): ?>
        <div class="mb-4 p-3 rounded <?php echo ($success ? 'bg-green-900/40 text-green-300 border border-green-700' : 'bg-red-900/40 text-red-300 border border-red-700'); ?>">
          <pre class="whitespace-pre-wrap text-sm"><?php echo htmlspecialchars($status); ?></pre>
        </div>
      <?php endif; ?>

      <form method="POST" class="space-y-6">
        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label class="block mb-1" for="subject">Subject</label>
            <input id="subject" name="subject" type="text"
                   value="<?php echo htmlspecialchars($default_subject); ?>"
                   required
                   class="w-full px-4 py-2 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600"/>
          </div>
          <div>
            <label class="block mb-1" for="search">Search Users</label>
            <input id="search" type="text" placeholder="Type to filter by name or email…"
                   class="w-full px-4 py-2 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600"/>
          </div>
        </div>

        <div>
          <label class="block mb-1" for="body">Message Body</label>
          <textarea id="body" name="body" rows="6" required
                    class="w-full px-4 py-2 bg-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-purple-600"><?php
                        echo htmlspecialchars($default_body);
                    ?></textarea>
        </div>

        <!-- قائمة المستخدمين -->
        <div class="mt-4">
          <div class="flex items-center justify-between mb-2">
            <h3 class="text-xl font-semibold">Recipients</h3>
            <label class="inline-flex items-center space-x-2 cursor-pointer">
              <input id="selectAll" type="checkbox" class="h-4 w-4 rounded border-gray-400">
              <span class="text-sm text-purple-200">Select All</span>
            </label>
          </div>

          <div class="bg-gray-900 rounded-lg border border-gray-700 overflow-hidden">
            <div class="max-h-72 overflow-auto">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-800 sticky top-0">
                  <tr>
                    <th class="px-4 py-3 text-left w-12">#</th>
                    <th class="px-4 py-3 text-left">Username</th>
                    <th class="px-4 py-3 text-left">Email</th>
                  </tr>
                </thead>
                <tbody id="usersTable">
                <?php if (!empty($all_users)): ?>
                    <?php foreach ($all_users as $idx => $u): ?>
                      <tr class="odd:bg-gray-800/40 even:bg-gray-800/20 user-row">
                        <td class="px-4 py-2">
                          <input type="checkbox"
                                 class="recipient-checkbox h-4 w-4 rounded border-gray-400"
                                 name="recipients[]"
                                 value="<?php echo htmlspecialchars($u['email']); ?>">
                        </td>
                        <td class="px-4 py-2 username"><?php echo htmlspecialchars($u['username'] ?? ('User#'.$u['id'])); ?></td>
                        <td class="px-4 py-2 email"><?php echo htmlspecialchars($u['email']); ?></td>
                      </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="px-4 py-3 text-center text-red-300">No users found.</td></tr>
                <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
          <p class="text-xs text-purple-200 mt-2">
            If no recipients are selected, the message will be sent to all users by default.
          </p>
        </div>

        <button type="submit"
                class="w-full md:w-auto md:min-w-48 bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded shadow">
          Send Message
        </button>
        <a href="admin_index.php" class="ml-3 text-purple-300 hover:text-purple-400">Back to Admin Home</a>
      </form>
    </div>
  </div>

  <script>
    // فلترة المستخدمين
    const searchInput = document.getElementById('search');
    const rows = Array.from(document.querySelectorAll('#usersTable .user-row'));
    searchInput?.addEventListener('input', function () {
      const q = this.value.toLowerCase();
      rows.forEach(row => {
        const name = row.querySelector('.username')?.textContent.toLowerCase() || '';
        const email = row.querySelector('.email')?.textContent.toLowerCase() || '';
        row.style.display = (name.includes(q) || email.includes(q)) ? '' : 'none';
      });
    });

    // تحديد/إلغاء تحديد الكل
    const selectAll = document.getElementById('selectAll');
    const checkboxes = () => Array.from(document.querySelectorAll('.recipient-checkbox'))
      .filter(cb => cb.closest('tr').style.display !== 'none'); // بس الظاهرة بعد الفلترة

    selectAll?.addEventListener('change', function () {
      checkboxes().forEach(cb => cb.checked = this.checked);
    });
  </script>
</body>
</html>
