<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/database.php';

// if (!defined('DB_SERVER')) define('DB_SERVER', 'localhost'); // Removed
// if (!defined('DB_USERNAME')) define('DB_USERNAME', 'root'); // Removed
// if (!defined('DB_PASSWORD')) define('DB_PASSWORD', ''); // Removed
// if (!defined('DB_NAME')) define('DB_NAME', 'pawsitive_match_db'); // Removed

$message = '';
$message_type = ''; // 'success' or 'error'

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email_input = trim($_POST['email']);

    if (empty($email_input)) {
        $message = "Please enter your email address.";
        $message_type = 'error';
    } elseif (!filter_var($email_input, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $message_type = 'error';
    } else {
        // $db = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME); // Removed
        if ($conn->connect_error) { // Using $conn
            error_log("Forgot Password DB Connection failed: " . $conn->connect_error); // Using $conn
            $message = "Database connection error. Please try again later.";
            $message_type = 'error';
        } else {
            $sql = "SELECT username, password FROM users WHERE email = ?";
            if ($stmt = $conn->prepare($sql)) { // Using $conn
                $stmt->bind_param("s", $email_input);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($username, $password);
                    $stmt->fetch();

                    // Attempt to send email 
                    $to = $email_input;
                    $subject = "Your Password Reminder - Pawsitive Match";
                    $body = "Hello " . htmlspecialchars($username) . ",\n\n";
                    $body .= "You requested your password for Pawsitive Match.\n";
                    $body .= "Username: " . htmlspecialchars($username) . "\n";
                    $body .= "Password: " . htmlspecialchars($password) . "\n\n"; // Sending plaintext password
                    $body .= "If you did not request this, please ignore this email.\n\n";
                    $body .= "Regards,\nPawsitive Match Team";

                    // Basic headers
                    $headers = "From: no-reply@pawsitivematch.com" . "\r\n" .
                               "Reply-To: no-reply@pawsitivematch.com" . "\r\n" .
                               "X-Mailer: PHP/" . phpversion();

                    if (mail($to, $subject, $body, $headers)) {
                        $message = "If an account with that email exists, a password reminder has been sent.";
                        $message_type = 'success';
                    } else {
                        error_log("Forgot Password - mail() function failed for email: " . $email_input);
                        $message = "If an account with that email exists, a password reminder has been sent.";
                        $message_type = 'success'; 
                    }
                } else {
                    $message = "If an account with that email exists, a password reminder has been sent.";
                    $message_type = 'success'; 
                }
                $stmt->close();
            } else {
                error_log("Forgot Password DB Prepare failed: " . $conn->error); // Using $conn
                $message = "An error occurred. Please try again later.";
                $message_type = 'error';
            }
            // $db->close(); // Removed
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Forgot Password - Pawsitive Match</title>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/login.css"> 
    <link rel="stylesheet" href="css/footer.css" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link
      rel="stylesheet"
      as="style"
      onload="this.rel='stylesheet'"
      href="https://fonts.googleapis.com/css2?display=swap&family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&family=Plus+Jakarta+Sans%3Awght%40400%3B500%3B700%3B800"
    />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
</head>
<body>
    <div class="design-root">
      <div class="layout-container">
        <?php include __DIR__ . '/templates/header.php'; ?>
        <main class="flex flex-1 justify-center items-center py-8 px-4">
          <div class="w-full max-w-md">
            <div class="text-center mb-8">
              <h1 class="text-[#181311] text-3xl font-bold leading-tight tracking-[-0.015em] mb-2">Forgot Your Password?</h1>
              <p class="text-[#886f63] text-base font-normal">Enter your email address and we'll send you your login details.</p>
            </div>

            <?php if (!empty($message)): ?>
            <div class="<?php echo ($message_type == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'); ?> p-4 rounded mb-4">
                <?php echo htmlspecialchars($message); ?>
            </div>
            <?php endif; ?>

            <?php if ($message_type !== 'success'): ?>
            <form class="space-y-6" method="POST" action="forgot_password.php">
              <div>
                <label for="email" class="block text-[#181311] text-base font-medium leading-normal mb-2">
                  Email Address
                </label>
                <input
                  id="email"
                  name="email"
                  type="email"
                  placeholder="Enter your email address"
                  class="form-input w-full resize-none overflow-hidden rounded-xl text-[#181311] focus:outline-0 focus:ring-2 focus:ring-[#e6611e] focus:ring-opacity-20 border border-[#e5dfdc] bg-white focus:border-[#e6611e] h-12 placeholder:text-[#886f63] px-4 text-base font-normal leading-normal transition-all"
                  required
                />
              </div>
              <button
                type="submit"
                class="w-full cursor-pointer items-center justify-center overflow-hidden rounded-full h-12 bg-[#e6611e] text-white text-base font-bold leading-normal tracking-[0.015em] hover:bg-[#d4561a] focus:ring-2 focus:ring-[#e6611e] focus:ring-opacity-20 transition-all"
              >
                Send Reminder
              </button>
            </form>
            <?php endif; ?>
            <div class="text-center mt-6">
              <a href="login.php" class="text-[#e6611e] text-sm font-medium hover:text-[#d4561a] transition-colors">
                Back to Login
              </a>
            </div>
          </div>
        </main>
        <?php include __DIR__ . '/templates/footer.php'; ?>
      </div>
    </div>
    <script src="js/header.js"></script>
</body>
</html>
