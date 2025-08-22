<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$prefill_contact_name = '';
$prefill_contact_email = '';
$is_user_logged_in_contact = false; 

if (isset($_SESSION['user_loggedin']) && $_SESSION['user_loggedin'] === true) {
    $is_user_logged_in_contact = true;
    $prefill_contact_name = isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : (isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '');
    $prefill_contact_email = isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '';
}

$message_feedback = ''; 
require_once 'includes/database.php';

// Database connection details (replace with your actual credentials and db name)
// define('DB_SERVER', 'localhost'); // Removed
// define('DB_USERNAME', 'root'); // Removed
// define('DB_PASSWORD', ''); // Assuming default XAMPP empty password // Removed
// define('DB_NAME', 'pawsitive_match_db'); // Removed

// Attempt to connect to MySQL database
// $db = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME); // Removed

// Check connection
if($conn->connect_error){ // Using $conn
    $message_feedback = '<p style="color:red;">Database connection failed. Please try again later.</p>';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (session_status() == PHP_SESSION_NONE) {
        session_start(); // This session_start might be redundant if already started at the top
    }

    // Require login to submit contact form
    if (!isset($_SESSION['user_loggedin']) || $_SESSION['user_loggedin'] !== true) {
        $_SESSION['login_message'] = "Please log in to send a contact message.";
        $_SESSION['redirect_to_url'] = $_SERVER['REQUEST_URI'];
        header("Location: login.php");
        exit;
    }

    if ($conn->connect_error) { // Using $conn
        $message_feedback = '<p style="color:red;">Database connection failed. Please try again later.</p>';
    } else {
        // Use session data for user_id, name, and email
        $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : NULL;
        $name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : (isset($_SESSION['username']) ? $_SESSION['username'] : 'Anonymous');
        $email = isset($_SESSION['email']) ? $_SESSION['email'] : 'anonymous@example.com'; // Fallback, though email should be in session

        // Sanitize and validate input (subject and message still from POST)
        $subject = $conn->real_escape_string(trim($_POST['subject'])); // Using $conn
        $message_text = $conn->real_escape_string(trim($_POST['message'])); // Using $conn

        $errors = [];
        if (empty($subject)) {
            $errors[] = "Subject is required.";
        }
        if (empty($message_text)) {
            $errors[] = "Message is required.";
        }

        if (empty($errors)) {
            // Prepare an insert statement
            $sql = "INSERT INTO contact_messages (user_id, name, email, subject, message_text, submission_date, status) VALUES (?, ?, ?, ?, ?, NOW(), 'New')";

            if ($stmt = $conn->prepare($sql)) { // Using $conn
                // Bind variables to the prepared statement as parameters
                $stmt->bind_param("issss", $user_id, $name, $email, $subject, $message_text);

                // Attempt to execute the prepared statement
                if ($stmt->execute()) {
                    $message_feedback = '<p style="color:green;">Thank you for your message! We will get back to you shortly.</p>';
                } else {
                    $message_feedback = '<p style="color:red;">Error: Could not send your message. Please try again later.</p>';
                }
                $stmt->close();
            } else {
                $message_feedback = '<p style="color:red;">Error: Could not prepare your message. Please try again later.</p>';
            }
        } else {
            $message_feedback = '<p style="color:red;">Please correct the following errors:<br>' . implode('<br>', $errors) . '</p>';
        }
        // $db->close(); // Removed, $conn is managed globally
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact - Pawsitive Match</title>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/contact.css" />
    <link rel="stylesheet" href="css/footer.css" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link
      rel="stylesheet"
      as="style"
      onload="this.rel='stylesheet'"
      href="https://fonts.googleapis.com/css2?display=swap&family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&family=Plus+Jakarta+Sans%3Awght%40400%3B500%3B700%3B800"
    />
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64," />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  </head>
  <body>
    <div class="design-root">
      <div class="layout-container">
        <?php include __DIR__ . '/templates/header.php'; ?>
        <div class="px-40 flex flex-1 justify-center py-5">
          <div class="layout-content-container flex flex-col max-w-[920px] flex-1">
            <h2 class="section-title">Contact Us</h2>
            <?php if (!empty($message_feedback)): ?>
            <div class="form-feedback">
                <?php echo $message_feedback; ?>
            </div>
            <?php endif; ?>
            <form id="contact-form" method="POST" action="contact.php">
            <div class="application-form">
              <label class="form-label">
                <p class="form-field-label">Name</p>
                <input placeholder="Your Name" class="form-input" value="<?php echo $prefill_contact_name; ?>" name="name" <?php if ($is_user_logged_in_contact) echo 'readonly'; ?> />
              </label>
            </div>
            <div class="application-form">
              <label class="form-label">
                <p class="form-field-label">Email</p>
                <input placeholder="Your Email" class="form-input" value="<?php echo $prefill_contact_email; ?>" name="email" <?php if ($is_user_logged_in_contact) echo 'readonly'; ?> />
              </label>
            </div>
            <div class="application-form">
              <label class="form-label">
                <p class="form-field-label">Subject</p>
                <input placeholder="Subject" class="form-input" value="" name="subject" />
              </label>
            </div>
            <div class="application-form">
              <label class="form-label">
                <p class="form-field-label">Message</p>
                <textarea placeholder="Your Message" class="form-input" name="message"></textarea>
              </label>
            </div>
            <div class="form-button-container">
              <button type="submit" class="form-button">
                <span class="truncate">Send Message</span>
              </button>
            </div>
            </form>
          </div>
          <div class="layout-content-container flex flex-col w-[360px]">
            <h3 class="sidebar-title">Our Location</h3>
            <p class="sidebar-text">1234 Paws Avenue, San Francisco, CA 94101</p>
            <p class="sidebar-text">(415) 555-1234</p>
            <p class="sidebar-text">info@pawsandclaws.org</p>
            <h3 class="sidebar-title">Hours</h3>
            <p class="sidebar-text">Monday - Friday: 9 AM - 6 PM</p>
            <p class="sidebar-text">Saturday: 10 AM - 4 PM</p>
            <p class="sidebar-text">Sunday: Closed</p>
          </div>
        </div>
        <?php include __DIR__ . '/templates/footer.php'; ?>
    <script src="js/header.js"></script>
  </body>
</html>