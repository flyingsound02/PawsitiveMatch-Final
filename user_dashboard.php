<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$update_messages = [];
$page_error_message = ''; 
require_once 'includes/database.php';

// Database connection details - Removed
// define('DB_SERVER', 'localhost');
// define('DB_USERNAME', 'root');
// define('DB_PASSWORD', '');
// define('DB_NAME', 'pawsitive_match_db');

// Establish main database connection - Removed
// $db = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) { // Using $conn
    error_log("Connection failed: " . $conn->connect_error); // Using $conn
    $page_error_message = "Database connection error. Please try again later.";
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update_profile') {
        $update_messages[] = ['type' => 'error', 'text' => 'Database connection error. Profile update failed.'];
    }
}

// Handle Profile Update
if (!$conn->connect_error && $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update_profile') { // Using $conn
    $new_username = trim($_POST['new_username']);
    $new_email = trim($_POST['new_email']);
    $current_password_input = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_new_password = $_POST['confirm_new_password'];
    $user_id_to_update = $_SESSION['user_id'];

    if (empty($new_username) || empty($new_email)) {
        $update_messages[] = ['type' => 'error', 'text' => 'Username and Email cannot be empty.'];
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $update_messages[] = ['type' => 'error', 'text' => 'Invalid email format.'];
    } else {
            $stmt_current_user = $conn->prepare("SELECT username, email, password FROM users WHERE user_id = ?"); // Using $conn
        $stmt_current_user->bind_param("i", $user_id_to_update);
        $stmt_current_user->execute();
        $current_user_result = $stmt_current_user->get_result();
        $current_user_data = $current_user_result->fetch_assoc();
        $stmt_current_user->close();

        if (!$current_user_data) {
            $update_messages[] = ['type' => 'error', 'text' => 'Could not retrieve current user data.'];
        } else {
            $current_db_username = $current_user_data['username'];
            $current_db_email = $current_user_data['email'];
                $current_db_password = $current_user_data['password'];
            $can_proceed = true;

            $email_changed = ($new_email !== $current_db_email);
            $password_changed = !empty($new_password);
            $username_changed = ($new_username !== $current_db_username);

            if ($email_changed || $password_changed) {
                if (empty($current_password_input)) {
                    $update_messages[] = ['type' => 'error', 'text' => 'Current password is required to change email or password.'];
                    $can_proceed = false;
                } elseif ($current_password_input !== $current_db_password) {
                    $update_messages[] = ['type' => 'error', 'text' => 'Incorrect current password.'];
                    $can_proceed = false;
                }
            }

            if ($can_proceed && $password_changed) {
                if (strlen($new_password) < 6) { 
                    $update_messages[] = ['type' => 'error', 'text' => 'New password must be at least 6 characters long.'];
                    $can_proceed = false;
                } elseif ($new_password !== $confirm_new_password) {
                    $update_messages[] = ['type' => 'error', 'text' => 'New passwords do not match.'];
                    $can_proceed = false;
                }
            }

            if ($can_proceed && $username_changed) {
                $stmt_check_username = $conn->prepare("SELECT user_id FROM users WHERE username = ? AND user_id != ?"); // Using $conn
                $stmt_check_username->bind_param("si", $new_username, $user_id_to_update);
                $stmt_check_username->execute();
                if ($stmt_check_username->get_result()->num_rows > 0) {
                    $update_messages[] = ['type' => 'error', 'text' => 'Username already taken. Please choose another.'];
                    $can_proceed = false;
                }
                $stmt_check_username->close();
            }

            if ($can_proceed && $email_changed) {
                $stmt_check_email = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?"); // Using $conn
                $stmt_check_email->bind_param("si", $new_email, $user_id_to_update);
                $stmt_check_email->execute();
                if ($stmt_check_email->get_result()->num_rows > 0) {
                    $update_messages[] = ['type' => 'error', 'text' => 'Email already registered. Please use another.'];
                    $can_proceed = false;
                }
                $stmt_check_email->close();
            }

            if ($can_proceed) {
                $update_clauses = [];
                $params = [];
                $param_types = "";

                if ($username_changed) {
                    $update_clauses[] = "username = ?";
                    $params[] = $new_username;
                    $param_types .= "s";
                }
                if ($email_changed) {
                    $update_clauses[] = "email = ?";
                    $params[] = $new_email;
                    $param_types .= "s";
                }
                if ($password_changed) {
                    $update_clauses[] = "password = ?";
                    $params[] = $new_password;
                    $param_types .= "s";
                }

                if (!empty($update_clauses)) {
                    $sql_update = "UPDATE users SET " . implode(", ", $update_clauses) . " WHERE user_id = ?";
                    $params[] = $user_id_to_update;
                    $param_types .= "i";

                    $stmt_update = $conn->prepare($sql_update); // Using $conn
                    $stmt_update->bind_param($param_types, ...$params);

                    if ($stmt_update->execute()) {
                        $update_messages[] = ['type' => 'success', 'text' => 'Profile updated successfully!'];
                        if ($username_changed) $_SESSION['full_name'] = $new_username; // Assuming full_name is username
                        if ($email_changed) $_SESSION['email'] = $new_email;
                    } else {
                        $update_messages[] = ['type' => 'error', 'text' => 'Error updating profile: ' . $stmt_update->error];
                    }
                    $stmt_update->close();
                } else {
                    $update_messages[] = ['type' => 'info', 'text' => 'No changes were made to the profile.'];
                }
            }
        }
    }
}

// Check user login status AFTER potential profile update logic
if (!isset($_SESSION['user_loggedin']) || $_SESSION['user_loggedin'] !== true) {
    // if ($db && !$db->connect_error) $db->close(); // Removed
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
// Use session data primarily, as it would be updated by the profile logic if changes occurred
$full_name = $_SESSION['full_name'] ?? 'User';
$user_email = $_SESSION['email'] ?? '';

// Fetch user email if not in session (e.g. first load or session var lost)
if (!$conn->connect_error && empty($user_email) && isset($user_id)) { // Using $conn
    $email_sql = "SELECT email FROM users WHERE user_id = ?";
    if ($email_stmt = $conn->prepare($email_sql)) { // Using $conn
        $email_stmt->bind_param("i", $user_id);
        $email_stmt->execute();
        $email_result = $email_stmt->get_result();
        if ($email_row = $email_result->fetch_assoc()) {
            $user_email = $email_row['email'];
            $_SESSION['email'] = $user_email;
        }
        $email_stmt->close();
    }
}

$applications = []; // This will store detailed application info

// Fetch applications (if DB connection is okay)
if (!$conn->connect_error && isset($user_id)) { // Ensure user_id is set and Using $conn
    $sql_detailed_applications = "SELECT aa.application_id, aa.application_date, aa.status,
                                    p.name as animal_name, p.species, p.breed, p.primary_image_url as image_url
                             FROM adoption_applications aa
                             JOIN pets p ON aa.animal_id = p.pet_id
                             WHERE aa.user_id = ?
                             ORDER BY aa.application_date DESC";
    if ($stmt_detailed_applications = $conn->prepare($sql_detailed_applications)) { // Using $conn
        $stmt_detailed_applications->bind_param("i", $user_id);
        $stmt_detailed_applications->execute();
        $result_detailed_applications = $stmt_detailed_applications->get_result();
        while ($row_detailed_app = $result_detailed_applications->fetch_assoc()) {
            $applications[] = $row_detailed_app; // Populate the $applications array
        }
        $stmt_detailed_applications->close();
    }
}

$volunteer_applications_data = []; 

if (!$conn->connect_error && isset($user_id)) { // Using $conn
    $sql_volunteer_applications = "SELECT va.application_date, va.status, va.applicant_name,
                                      vr.role_name, vr.description AS role_description
                               FROM volunteer_applications va
                               JOIN volunteer_roles vr ON va.role_id = vr.role_id
                               WHERE va.user_id = ?
                               ORDER BY va.application_date DESC";
    if ($stmt_volunteer_applications = $conn->prepare($sql_volunteer_applications)) { // Using $conn
        $stmt_volunteer_applications->bind_param("i", $user_id);
        $stmt_volunteer_applications->execute();
        $result_volunteer_applications = $stmt_volunteer_applications->get_result();
        while ($row_volunteer_app = $result_volunteer_applications->fetch_assoc()) {
            $volunteer_applications_data[] = $row_volunteer_app; 
        }
        $stmt_volunteer_applications->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Dashboard - Pawsitive Match</title>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link
      rel="stylesheet"
      as="style"
      onload="this.rel='stylesheet'"
      href="https://fonts.googleapis.com/css2?display=swap&family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&family=Plus+Jakarta+Sans%3Awght%40400%3B500%3B700%3B800"
    />
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64," />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css" />
  </head>
  <body>
    <div class="relative flex min-h-screen flex-col bg-white group/design-root overflow-x-hidden" style='font-family: "Plus Jakarta Sans", "Noto Sans", sans-serif;'>
      <div class="layout-container flex h-full grow flex-col">
        <?php include __DIR__ . '/templates/header.php'; ?>
        <div class="gap-1 px-6 flex flex-1 justify-center py-5">
          <div class="layout-content-container flex flex-col w-80 border-r border-gray-300">
            <div class="flex h-full min-h-[700px] flex-col justify-between bg-white p-4">
              <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-2">
                  <div class="flex items-center gap-3 px-3 py-2 bg-gray-100 rounded-md">
                    <div class="text-[#181311]" data-icon="User" data-size="24px" data-weight="fill">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" fill="currentColor" viewBox="0 0 256 256">
                        <path
                          d="M230.93,220a8,8,0,0,1-6.93,4H32a8,8,0,0,1-6.92-12c15.23-26.33,38.7-45.21,66.09-54.16a72,72,0,1,1,73.66,0c27.39,8.95,50.86,27.83,66.09,54.16A8,8,0,0,1,230.93,220Z"
                        ></path>
                      </svg>
                    </div>
                    <a href="#update-profile" class="sidebar-link text-[#181311] text-sm font-medium leading-normal">Profile</a>
                  </div>
                  <div class="flex items-center gap-3 px-3 py-2">
                    <div class="text-[#181311]" data-icon="File" data-size="24px" data-weight="regular">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" fill="currentColor" viewBox="0 0 256 256">
                        <path
                          d="M213.66,82.34l-56-56A8,8,0,0,0,152,24H56A16,16,0,0,0,40,40V216a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V88A8,8,0,0,0,213.66,82.34ZM160,51.31,188.69,80H160ZM200,216H56V40h88V88a8,8,0,0,0,8,8h48V216Z"
                        ></path>
                      </svg>
                    </div>
                    <a href="#view-applications" class="sidebar-link text-[#181311] text-sm font-medium leading-normal">Adoption Applications</a>
                  </div>
                  <div class="flex items-center gap-3 px-3 py-2">
                    <div class="text-[#181311]" data-icon="File" data-size="24px" data-weight="regular">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" fill="currentColor" viewBox="0 0 256 256">
                        <path
                          d="M213.66,82.34l-56-56A8,8,0,0,0,152,24H56A16,16,0,0,0,40,40V216a16,16,0,0,0,16,16H200a16,16,0,0,0,16-16V88A8,8,0,0,0,213.66,82.34ZM160,51.31,188.69,80H160ZM200,216H56V40h88V88a8,8,0,0,0,8,8h48V216Z"
                        ></path>
                      </svg>
                    </div>
                    <a href="#view-volunteer-applications" class="sidebar-link text-[#181311] text-sm font-medium leading-normal">Volunteer Applications</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
            <?php if (!empty($error_message)): ?>
            <div class="p-4 bg-red-100 text-red-700"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            <div class="flex flex-wrap justify-between gap-3 p-4">
              <p class="text-[#181311] tracking-light text-[32px] font-bold leading-tight min-w-72">Welcome, <?php echo htmlspecialchars($full_name); ?></p>
            </div>

            <!-- Update Profile Section -->
            <div id="profile-content">
              <div id="update-profile" class="p-4">
                <h3 class="text-[#181311] text-lg font-bold leading-tight tracking-[-0.015em] mb-4">Update Profile</h3>

              <?php if (!empty($update_messages)): ?>
                <div class="mb-4">
                  <?php foreach ($update_messages as $message): ?>
                    <div class="user-dashboard-alert p-3 rounded-md <?php echo ($message['type'] == 'success') ? 'bg-green-100 text-green-700' : (($message['type'] == 'info') ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700'); ?>" role="alert">
                      <?php echo htmlspecialchars($message['text']); ?>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <form method="POST" action="user_dashboard.php#update-profile">
                <input type="hidden" name="action" value="update_profile">
                <div class="mb-4">
                  <label for="new_username" class="block text-sm font-medium text-gray-700">Username</label>
                  <input type="text" name="new_username" id="new_username" value="<?php echo htmlspecialchars($full_name); ?>" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                </div>
                <div class="mb-4">
                  <label for="new_email" class="block text-sm font-medium text-gray-700">Email</label>
                  <input type="email" name="new_email" id="new_email" placeholder="your.email@example.com" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="<?php echo htmlspecialchars($user_email); ?>" required>
                </div>
                <div class="mb-4">
                  <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password <span class="text-xs">(required to update email or password)</span></label>
                  <input type="password" name="current_password" id="current_password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div class="mb-4">
                  <label for="new_password" class="block text-sm font-medium text-gray-700">New Password (leave blank if no change)</label>
                  <input type="password" name="new_password" id="new_password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div class="mb-4">
                  <label for="confirm_new_password" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                  <input type="password" name="confirm_new_password" id="confirm_new_password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <button type="submit" class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-full h-10 px-4 bg-[#e6611e] text-white text-sm font-bold leading-normal tracking-[0.015em]">
                  Update Profile
                </button>
              </form>
              </div>
            </div>

            <!-- View Application for Pet Adoption Section -->
            <div id="applications-content" style="display: none;">
              <div id="view-applications" class="p-4">
                
                <?php if (!empty($applications)): ?>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <?php foreach ($applications as $application): ?>
                    <div class="bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden">
                      <?php
                        $image_url = !empty($application['image_url']) ? htmlspecialchars($application['image_url']) : 'images/placeholder-image.png'; // Default placeholder
                      ?>
                      <img class="w-full h-56 object-cover" src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($application['animal_name']); ?>">
                      <div class="p-5">
                        <h4 class="text-xl font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($application['animal_name']); ?></h4>
                        <p class="text-sm text-gray-600 mb-2">
                          <?php echo htmlspecialchars($application['breed']); ?>
                        </p>
                        <p class="text-sm text-gray-500 mb-1">
                          Applied on: <?php echo date('F j, Y', strtotime($application['application_date'])); ?>
                        </p>
                        <?php
                          $status_color = 'text-gray-700';
                          $status_bg = 'bg-gray-100';
                          switch (strtolower($application['status'])) {
                              case 'approved':
                                  $status_color = 'text-green-700';
                                  $status_bg = 'bg-green-100';
                                  break;
                              case 'rejected':
                                  $status_color = 'text-red-700';
                                  $status_bg = 'bg-red-100';
                                  break;
                              case 'pending':
                                  $status_color = 'text-yellow-700';
                                  $status_bg = 'bg-yellow-100';
                                  break;
                          }
                        ?>
                        <p class="text-sm mb-0">Status:
                          <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $status_bg; ?> <?php echo $status_color; ?>">
                            <?php echo htmlspecialchars(ucfirst($application['status'])); ?>
                          </span>
                        </p>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <div class="text-center py-10">
                  <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                  </svg>
                  <h3 class="mt-2 text-sm font-medium text-gray-900">No applications yet</h3>
                  <p class="mt-1 text-sm text-gray-500">You have not submitted any adoption applications.</p>
                  <div class="mt-6">
                    <a href="adopt.php" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#e6611e] hover:bg-[#d35213] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#e6611e]">
                      <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v4h4a1 1 0 110 2h-4v4a1 1 0 11-2 0v-4H5a1 1 0 110-2h4V4a1 1 0 011-1z" clip-rule="evenodd" />
                      </svg>
                      Find a Pet
                    </a>
                  </div>
                </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- View Volunteer Applications Section -->
            <div id="volunteer-applications-content" style="display: none;">
              <div id="view-volunteer-applications" class="p-4">
                
                <?php if (!empty($volunteer_applications_data)): ?>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <?php foreach ($volunteer_applications_data as $vol_app): ?>
                    <div class="bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden">
                      <div class="p-5">
                        <h4 class="text-xl font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($vol_app['role_name']); ?></h4>
                        <p class="text-sm text-gray-600 mb-2"><?php echo htmlspecialchars($vol_app['role_description']); ?></p>
                        <p class="text-sm text-gray-500 mb-1">Applied by: <?php echo htmlspecialchars($vol_app['applicant_name']); ?></p>
                        <p class="text-sm text-gray-500 mb-1">Applied on: <?php echo date('F j, Y', strtotime($vol_app['application_date'])); ?></p>
                        <?php
                          $vol_status_color = 'text-gray-700';
                          $vol_status_bg = 'bg-gray-100';
                          switch (strtolower($vol_app['status'])) {
                              case 'approved':
                                  $vol_status_color = 'text-green-700';
                                  $vol_status_bg = 'bg-green-100';
                                  break;
                              case 'rejected':
                                  $vol_status_color = 'text-red-700';
                                  $vol_status_bg = 'bg-red-100';
                                  break;
                              case 'pending':
                                  $vol_status_color = 'text-yellow-700';
                                  $vol_status_bg = 'bg-yellow-100';
                                  break;
                          }
                        ?>
                        <p class="text-sm mb-0">Status:
                          <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $vol_status_bg; ?> <?php echo $vol_status_color; ?>">
                            <?php echo htmlspecialchars(ucfirst($vol_app['status'])); ?>
                          </span>
                        </p>
                      </div>
                    </div>
                  <?php endforeach; ?>
                  </div>
                <?php else: ?>
                <div class="text-center py-10">
                  <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                  </svg>
                  <h3 class="mt-2 text-sm font-medium text-gray-900">No volunteer applications yet</h3>
                  <p class="mt-1 text-sm text-gray-500">You have not submitted any volunteer applications.</p>
                  <div class="mt-6">
                    <a href="volunteer.php" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-[#e6611e] hover:bg-[#d35213] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#e6611e]">
                       Volunteer With Us
                    </a>
                  </div>
                </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <?php include __DIR__ . '/templates/footer.php'; ?>
      </div>
    </div>
    <script src="js/user_dashboard.js"></script>
    <script src="js/header.js"></script>
  </body>
</html>