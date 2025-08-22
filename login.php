<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// For displaying messages from protected pages
$system_message = '';
if (isset($_SESSION['login_message'])) {
    $system_message = "<div class='bg-blue-100 text-blue-700 p-4 rounded mb-4'>" . htmlspecialchars($_SESSION['login_message']) . "</div>";
    unset($_SESSION['login_message']);
}
require_once 'includes/database.php';

// Define DB constants once globally for this script - Removed
// define('DB_SERVER', 'localhost');
// define('DB_USERNAME', 'root');
// define('DB_PASSWORD', '');
// define('DB_NAME', 'pawsitive_match_db');

// Redirect to dashboard if already logged in
if (isset($_SESSION['user_loggedin']) && $_SESSION['user_loggedin'] === true) {
    header("Location: user_dashboard.php");
    exit;
}
// Also check for admin already logged in
if (isset($_SESSION['admin_loggedin']) && $_SESSION['admin_loggedin'] === true) {
    header("Location: admin_dashboard.php");
    exit;
}

$login_err_msg = '';
$register_err_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // $db = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME); // Removed, $conn from database.php

    if ($conn->connect_error) { // Using $conn
        error_log("Connection failed: " . $conn->connect_error); // Using $conn
        $login_err_msg = $register_err_msg = "Database connection error. Please try again later.";
    } else {
        if (isset($_POST['action']) && $_POST['action'] == 'register') {
            $username = $conn->real_escape_string(trim($_POST['username'])); // Using $conn
            $email = $conn->real_escape_string(trim($_POST['email'])); // Using $conn
            $password = trim($_POST['password']);
            $fullname = $conn->real_escape_string(trim($_POST['fullname'])); // Using $conn

            $errors = [];
            if (empty($username)) $errors[] = "Username is required.";
            if (empty($email)) $errors[] = "Email is required.";
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
            if (empty($password)) $errors[] = "Password is required.";
            if (empty($fullname)) $errors[] = "Full Name is required.";

            // Terms of Service validation
            if (!isset($_POST['terms_agreed'])) {
                $errors[] = "You must agree to the Terms of Service to register.";
            }

            if (empty($errors)) {
                $sql = "SELECT user_id FROM users WHERE username = ? OR email = ?";
                if ($stmt = $conn->prepare($sql)) { // Using $conn
                    $stmt->bind_param("ss", $username, $email);
                    $stmt->execute();
                    $stmt->store_result();
                    if ($stmt->num_rows > 0) {
                        $errors[] = "Username or email already exists.";
                    }
                    $stmt->close();
                }

                if (empty($errors)) {
                    $sql = "INSERT INTO users (username, email, password, full_name, registration_date) VALUES (?, ?, ?, ?, NOW())";
                    if ($stmt = $conn->prepare($sql)) { // Using $conn
                        $stmt->bind_param("ssss", $username, $email, $password, $fullname);
                        if ($stmt->execute()) {
                            $_SESSION['register_success'] = "Registration successful! Please log in.";
                            header("Location: login.php");
                            exit;
                        } else {
                            $register_err_msg = "Error registering. Please try again.";
                            error_log("SQL Error: " . $stmt->error);
                        }
                        $stmt->close();
                    } else {
                        $register_err_msg = "Database error. Please try again.";
                        error_log("SQL Prepare Error: " . $conn->error); // Using $conn
                    }
                } else {
                    $register_err_msg = implode('<br>', $errors);
                }
            } else {
                $register_err_msg = implode('<br>', $errors);
            }
        } else {
            // Login logic
            $username_input = $conn->real_escape_string(trim($_POST['username'])); // Using $conn
            $password_input = trim($_POST['password']);

            if (empty($username_input) || empty($password_input)) {
                $login_err_msg = "Please enter both username and password.";
            } else {
                // Attempt to log in as admin first
                $sql_admin = "SELECT admin_id, username, email, password, full_name FROM admins WHERE username = ?";
                if ($stmt_admin = $conn->prepare($sql_admin)) { // Using $conn
                    $stmt_admin->bind_param("s", $username_input);
                    if ($stmt_admin->execute()) {
                        $stmt_admin->store_result();
                        if ($stmt_admin->num_rows == 1) {
                            $db_admin_email = '';
                            $stmt_admin->bind_result($admin_id, $db_admin_username, $db_admin_email, $db_admin_password, $db_admin_full_name);
                            if ($stmt_admin->fetch()) {
                                // Admin passwords are plain text as per requirement
                                if ($password_input === $db_admin_password) {
                                    $_SESSION['admin_loggedin'] = true;
                                    $_SESSION['admin_id'] = $admin_id;
                                    $_SESSION['admin_username'] = $db_admin_username;
                                    $_SESSION['admin_email'] = $db_admin_email;
                                    $_SESSION['admin_full_name'] = !empty($db_admin_full_name) ? $db_admin_full_name : $db_admin_username;

                                    // Update last_login for admin
                                    $update_last_login_sql = "UPDATE admins SET last_login = NOW() WHERE admin_id = ?";
                                    if($stmt_update_login = $conn->prepare($update_last_login_sql)) { // Using $conn
                                        $stmt_update_login->bind_param("i", $admin_id);
                                        $stmt_update_login->execute();
                                        $stmt_update_login->close();
                                    }

                                    if (isset($_SESSION['redirect_to_url'])) {
                                        $redirect_url = $_SESSION['redirect_to_url'];
                                        unset($_SESSION['redirect_to_url']);
                                        if (isset($_SESSION['form_post_data'])) {
                                            unset($_SESSION['form_post_data']);
                                        }
                                        header("Location: " . $redirect_url);
                                        exit;
                                    }
                                    header("Location: admin_dashboard.php");
                                    exit;
                                }
                            }
                        }
                    } else {
                        error_log("Admin Login SQL Execute Error: " . $stmt_admin->error);
                    }
                    $stmt_admin->close();
                } else {
                    error_log("Admin Login SQL Prepare Error: " . $conn->error); // Using $conn
                }

                // If not logged in as admin, attempt to log in as user
                $sql_user = "SELECT user_id, username, email, password, full_name FROM users WHERE username = ?";
                if ($stmt_user = $conn->prepare($sql_user)) { // Using $conn
                    $stmt_user->bind_param("s", $username_input);
                    if ($stmt_user->execute()) {
                        $stmt_user->store_result();
                        if ($stmt_user->num_rows == 1) {
                            $db_user_email = '';
                            $stmt_user->bind_result($user_id, $db_user_username, $db_user_email, $db_user_password, $db_user_full_name);
                            if ($stmt_user->fetch()) {
                                // User passwords are plain text as per requirement
                                if ($password_input === $db_user_password) {
                                    $_SESSION['user_loggedin'] = true;
                                    $_SESSION['user_id'] = $user_id;
                                    $_SESSION['username'] = $db_user_username;
                                    $_SESSION['email'] = $db_user_email;
                                    $_SESSION['full_name'] = !empty($db_user_full_name) ? $db_user_full_name : $db_user_username;

                                    if (isset($_SESSION['redirect_to_url'])) {
                                        $redirect_url = $_SESSION['redirect_to_url'];
                                        unset($_SESSION['redirect_to_url']);
                                        if (isset($_SESSION['form_post_data'])) {
                                            unset($_SESSION['form_post_data']);
                                        }
                                        header("Location: " . $redirect_url);
                                        exit;
                                    }
                                    header("Location: user_dashboard.php");
                                    exit;
                                }
                            }
                        }
                    } else {
                        $login_err_msg = "Error executing user query. Please try again.";
                        error_log("User Login SQL Execute Error: " . $stmt_user->error);
                    }
                    $stmt_user->close();
                } else {
                    $login_err_msg = "Database error (user). Please try again.";
                    error_log("User Login SQL Prepare Error: " . $conn->error); // Using $conn
                }

                // If neither admin nor user login was successful
                if (empty($login_err_msg)) {
                    $login_err_msg = "Invalid username or password.";
                }
            }
        }
        // if ($db && $db->connect_errno === 0) $db->close(); // Removed, $conn managed globally
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Pawsitive Match</title>
    <link rel="stylesheet" href="css/header.css">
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
        <main class="flex flex-1 justify-center items-center py-8 px-4">
          <div class="w-full max-w-md">
            <div class="text-center mb-8">
              <h1 id="form-title" class="text-[#181311] text-3xl font-bold leading-tight tracking-[-0.015em] mb-2">Welcome back</h1>
              <p id="form-subtitle" class="text-[#886f63] text-base font-normal">Sign in to your account to continue</p>
            </div>
            <?php echo $system_message; ?>
            <?php if (!empty($login_err_msg) && !isset($_POST['action'])): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4"><?php echo $login_err_msg; ?></div>
            <?php endif; ?>
            <?php if (!empty($register_err_msg) && isset($_POST['action']) && $_POST['action'] == 'register'): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4"><?php echo $register_err_msg; ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['register_success'])): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4"><?php echo htmlspecialchars($_SESSION['register_success']); unset($_SESSION['register_success']); ?></div>
            <?php endif; ?>
            <div class="mb-8">
              <div class="flex border-b border-[#e5dfdc]">
                <button id="login-tab" onclick="switchToLogin()" class="flex-1 flex flex-col items-center justify-center border-b-[3px] border-b-[#e6611e] text-[#181311] pb-3 pt-4 font-bold text-sm tracking-[0.015em] transition-colors">
                  Login
                </button>
                <button id="register-tab" onclick="switchToRegister()" class="flex-1 flex flex-col items-center justify-center border-b-[3px] border-b-transparent text-[#886f63] pb-3 pt-4 font-bold text-sm tracking-[0.015em] hover:text-[#181311] transition-colors">
                  Register
                </button>
              </div>
            </div>
            <form class="space-y-6" method="POST">
              <input type="hidden" name="action" id="form-action" value="login">
                <div id="fullname-field" style="display: none;">
                <label for="fullname" class="block text-[#181311] text-base font-medium leading-normal mb-2">
                  Full Name
                </label>
                <input
                  id="fullname"
                  name="fullname"
                  type="text"
                  placeholder="Enter your full name"
                  class="form-input w-full resize-none overflow-hidden rounded-xl text-[#181311] focus:outline-0 focus:ring-2 focus:ring-[#e6611e] focus:ring-opacity-20 border border-[#e5dfdc] bg-white focus:border-[#e6611e] h-12 placeholder:text-[#886f63] px-4 text-base font-normal leading-normal transition-all"
                />
              </div>
              <div id="username-field">
                <label for="username" class="block text-[#181311] text-base font-medium leading-normal mb-2">
                  Username
                </label>
                <input
                  id="username"
                  name="username"
                  type="text"
                  placeholder="Enter your username"
                  class="form-input w-full resize-none overflow-hidden rounded-xl text-[#181311] focus:outline-0 focus:ring-2 focus:ring-[#e6611e] focus:ring-opacity-20 border border-[#e5dfdc] bg-white focus:border-[#e6611e] h-12 placeholder:text-[#886f63] px-4 text-base font-normal leading-normal transition-all"
                  required
                />
              </div>
              <div id="email-field" style="display: none;">
                <label for="email" class="block text-[#181311] text-base font-medium leading-normal mb-2">
                  Email Address
                </label>
                <input
                  id="email"
                  name="email"
                  type="email"
                  placeholder="Enter your email address"
                  class="form-input w-full resize-none overflow-hidden rounded-xl text-[#181311] focus:outline-0 focus:ring-2 focus:ring-[#e6611e] focus:ring-opacity-20 border border-[#e5dfdc] bg-white focus:border-[#e6611e] h-12 placeholder:text-[#886f63] px-4 text-base font-normal leading-normal transition-all"
                />
              </div>
              <div>
                <label for="password" class="block text-[#181311] text-base font-medium leading-normal mb-2">
                  Password
                </label>
                <input
                  id="password"
                  name="password"
                  type="password"
                  placeholder="Enter your password"
                  class="form-input w-full resize-none overflow-hidden rounded-xl text-[#181311] focus:outline-0 focus:ring-2 focus:ring-[#e6611e] focus:ring-opacity-20 border border-[#e5dfdc] bg-white focus:border-[#e6611e] h-12 placeholder:text-[#886f63] px-4 text-base font-normal leading-normal transition-all"
                  required
                />
              </div>
              <div id="checkbox-section" class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <input
                    id="terms_agreed"
                    name="terms_agreed"
                    type="checkbox"
                    class="h-5 w-5 rounded border-[#e5dfdc] border-2 bg-transparent text-[#e6611e] checked:bg-[#e6611e] checked:border-[#e6611e] focus:ring-2 focus:ring-[#e6611e] focus:ring-opacity-20 focus:border-[#e6611e] transition-all"
                    style="display: none;"
                  />
                  <label id="checkbox-label" for="terms_agreed" class="text-[#181311] text-base font-normal leading-normal cursor-pointer" style="display: none;">
                    I agree to the Terms of Service
                  </label>
                </div>
                <a id="forgot-password-link" href="forgot_password.php" class="text-[#e6611e] text-sm font-medium hover:text-[#d4561a] transition-colors">
                  Forgot Password?
                </a>
              </div>
              <button
                type="submit"
                id="submit-button"
                class="w-full cursor-pointer items-center justify-center overflow-hidden rounded-full h-12 bg-[#e6611e] text-white text-base font-bold leading-normal tracking-[0.015em] hover:bg-[#d4561a] focus:ring-2 focus:ring-[#e6611e] focus:ring-opacity-20 transition-all"
              >
                Sign In
              </button>
            </form>
          </div>
        </main>
        <?php include __DIR__ . '/templates/footer.php'; ?>
      </div>
    </div>
    <script src="js/login.js"></script>
    <script src="js/header.js"></script>
    <script>
      let isLoginMode = true;
      
      function switchToLogin() {
        isLoginMode = true;
        updateUI();
      }
      
      function switchToRegister() {
        isLoginMode = false;
        updateUI();
      }
      
      function updateUI() {
        const loginTab = document.getElementById('login-tab');
        const registerTab = document.getElementById('register-tab');
        const formTitle = document.getElementById('form-title');
        const formSubtitle = document.getElementById('form-subtitle');
        const checkboxLabel = document.getElementById('checkbox-label');
        const checkboxInput = document.getElementById('terms_agreed');
        const forgotPasswordLink = document.getElementById('forgot-password-link');
        const submitButton = document.getElementById('submit-button');
        const formAction = document.getElementById('form-action');
        const emailField = document.getElementById('email-field');
        const fullnameField = document.getElementById('fullname-field');
        const fullnameInput = document.getElementById('fullname');

        if (isLoginMode) {
          // Login mode styling
          loginTab.className = "flex-1 flex flex-col items-center justify-center border-b-[3px] border-b-[#e6611e] text-[#181311] pb-3 pt-4 font-bold text-sm tracking-[0.015em] transition-colors";
          registerTab.className = "flex-1 flex flex-col items-center justify-center border-b-[3px] border-b-transparent text-[#886f63] pb-3 pt-4 font-bold text-sm tracking-[0.015em] hover:text-[#181311] transition-colors";
          
          // Update form content
          formTitle.textContent = "Welcome back";
          formSubtitle.textContent = "Sign in to your account to continue";
          submitButton.textContent = "Sign In";
          formAction.value = "login";
          
          // Hide register-specific fields
          emailField.style.display = "none";
          fullnameField.style.display = "none";
          fullnameInput.required = false;
          checkboxInput.style.display = "none";
          checkboxLabel.style.display = "none";
          forgotPasswordLink.style.display = "block";
        } else {
          // Register mode styling
          registerTab.className = "flex-1 flex flex-col items-center justify-center border-b-[3px] border-b-[#e6611e] text-[#181311] pb-3 pt-4 font-bold text-sm tracking-[0.015em] transition-colors";
          loginTab.className = "flex-1 flex flex-col items-center justify-center border-b-[3px] border-b-transparent text-[#886f63] pb-3 pt-4 font-bold text-sm tracking-[0.015em] hover:text-[#181311] transition-colors";
          
          // Update form content
          formTitle.textContent = "Create Account";
          formSubtitle.textContent = "Sign up to start helping pets find homes";
          submitButton.textContent = "Create Account";
          formAction.value = "register";
          
          // Show register-specific fields
          emailField.style.display = "block";
          fullnameField.style.display = "block";
          fullnameInput.required = true;
          checkboxInput.style.display = "block";
          checkboxLabel.style.display = "block";
          forgotPasswordLink.style.display = "none";
        }
      }
      
      // Initialize the form in login mode
      updateUI();
    </script>
</body>
</html>