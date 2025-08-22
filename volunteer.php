<?php
if (session_status() == PHP_SESSION_NONE) { 
    session_start();
}
$prefill_volunteer_name = '';
$prefill_volunteer_email = '';
$is_user_logged_in_volunteer = false;

if (isset($_SESSION['user_loggedin']) && $_SESSION['user_loggedin'] === true) {
    $is_user_logged_in_volunteer = true;
    $prefill_volunteer_name = isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : (isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '');
    $prefill_volunteer_email = isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '';
}

$php_message_feedback = ''; 
require_once 'includes/database.php';

// define('DB_SERVER', 'localhost'); // Removed
// define('DB_USERNAME', 'root'); // Removed
// define('DB_PASSWORD', ''); // Removed
// define('DB_NAME', 'pawsitive_match_db'); // Removed

// $db = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME); // Removed

if ($conn->connect_error) { // Using $conn
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['volunteer-role'])) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['user_loggedin']) || $_SESSION['user_loggedin'] !== true) {
        $_SESSION['login_message'] = "Please log in to submit a volunteer application.";
        $_SESSION['redirect_to_url'] = $_SERVER['REQUEST_URI'];
        header("Location: login.php");
        exit;
    }
    $user_id_to_insert = (int)$_SESSION['user_id']; // User is logged in

    if ($conn->connect_error) { // Using $conn
        $_SESSION['volunteer_form_feedback'] = json_encode(['type' => 'error', 'message' => 'Database connection error.']);
        $php_message_feedback = "Database error."; // Internal PHP feedback
    } else {
        $volunteer_role_title = $conn->real_escape_string(trim($_POST['volunteer-role'])); // This is role_name, Using $conn

        // Use session name if user is logged in and field is readonly, otherwise use POST data
        if ($is_user_logged_in_volunteer) {
            $full_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : $_SESSION['username']; // Use session name for applicant_name
        } else {
            $full_name = $conn->real_escape_string(trim($_POST['volunteer-name'])); // Fallback, Using $conn
        }
        $errors = [];

        if (empty($volunteer_role_title)) {
            $errors[] = "Volunteer role is missing.";
        }
        if (empty($full_name)) {
            $errors[] = "Full name is required.";
        }

        $email_from_form = $conn->real_escape_string(trim($_POST['volunteer-email'])); // Using $conn
        if (empty($email_from_form)) {
            $errors[] = "Email is required (for contact purposes).";
        } elseif (!filter_var($email_from_form, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format (for contact purposes).";
        }

        $role_id = null;
        if (empty($errors)) { 
            $role_sql = "SELECT role_id FROM volunteer_roles WHERE role_name = ?";
            if ($role_stmt = $conn->prepare($role_sql)) { // Using $conn
                $role_stmt->bind_param("s", $volunteer_role_title);
                $role_stmt->execute();
                $role_result = $role_stmt->get_result();
                if ($role_row = $role_result->fetch_assoc()) {
                    $role_id = $role_row['role_id'];
                } else {
                    $errors[] = "Invalid volunteer role specified.";
                }
                $role_stmt->close();
            } else {
                $errors[] = "Failed to verify volunteer role.";
            }
        }

        if (empty($errors) && $role_id !== null) { 
            $insert_sql = "INSERT INTO volunteer_applications (user_id, role_id, applicant_name, application_date, status) VALUES (?, ?, ?, NOW(), 'Pending')";
            if ($stmt = $conn->prepare($insert_sql)) { // Using $conn
                $stmt->bind_param("iis", $user_id_to_insert, $role_id, $full_name);
                if ($stmt->execute()) {
                    $_SESSION['volunteer_form_feedback'] = json_encode(['type' => 'success', 'message' => 'Application for ' . htmlspecialchars($volunteer_role_title) . ' submitted successfully!']);
                    $php_message_feedback = "Application submitted.";
                } else {
                    $errors[] = "Could not submit your application: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $errors[] = "Database error preparing application: " . $conn->error; // Using $conn
            }
        }

        if (!empty($errors)) { 
             $_SESSION['volunteer_form_feedback'] = json_encode(['type' => 'error', 'message' => implode(' ', $errors)]);
             $php_message_feedback = "Error: " . implode(' ', $errors);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pawsitive Match - Volunteer</title>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/volunteer.css" />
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
          <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
            <div class="hero-section">
              <div class="hero-section-container">
                <div class="hero-text-container">
                  <h1 class="hero-title">Volunteer with Pawsitive Match</h1>
                  <p class="hero-description">
                    Make a difference in the lives of animals in need. Join our team of dedicated volunteers and help us provide care, support, and love to pets awaiting their forever homes.
                  </p>
                </div>
              </div>
            </div>
            <h2 class="section-title">Why Volunteer?</h2>
            <p class="section-text">
              Volunteering at Pawsitive Match is a rewarding experience that allows you to directly impact the lives of animals. You'll be part of a passionate community, gain valuable skills, and help us achieve our mission of finding loving homes for every pet.
            </p>
            <h2 class="section-title">Volunteer Roles</h2>
            <div class="volunteer-role">
              <div class="role-container">
                <div class="role-text">
                  <div class="role-title-container">
                    <p class="role-title">Dog Walker</p>
                    <p class="role-description">
                      Provide exercise and socialization for dogs at our shelter. Enjoy the outdoors and help keep our furry friends happy and healthy.
                    </p>
                  </div>
                  <button class="role-button" data-role="Dog Walker">
                    <span class="truncate">Apply Now</span>
                  </button>
                </div>
              </div>
            </div>
            <div class="volunteer-role">
              <div class="role-container">
                <div class="role-text">
                  <div class="role-title-container">
                    <p class="role-title">Event Helper</p>
                    <p class="role-description">
                      Assist with adoption events, fundraisers, and community outreach. Help us spread the word about our mission and connect with potential adopters.
                    </p>
                  </div>
                  <button class="role-button" data-role="Event Helper">
                    <span class="truncate">Apply Now</span>
                  </button>
                </div>
              </div>
            </div>
            <div class="volunteer-role">
              <div class="role-container">
                <div class="role-text">
                  <div class="role-title-container">
                    <p class="role-title">Foster Parent</p>
                    <p class="role-description">
                      Open your home to a pet in need and provide temporary care. Offer a loving environment for animals who need extra attention or are not yet ready for adoption.
                    </p>
                  </div>
                  <button class="role-button" data-role="Foster Parent">
                    <span class="truncate">Apply Now</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php include __DIR__ . '/templates/footer.php'; ?>
      </div>
    </div>

    <!-- Dog Walker Modal -->
    <div id="dog-walker-modal" class="modal" style="display: none;">
      <div class="modal-content">
        <span class="close-button">&times;</span>
        <h2>Volunteer Application</h2>
        <form id="dog-walker-form" method="POST" action="volunteer.php">
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-role-dog-walker-modal">Applying for:</label>
            <input type="text" id="volunteer-role-dog-walker-modal" name="volunteer-role" class="form-input" readonly value="Dog Walker" />
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-name-dog-walker-modal">Full Name:</label>
            <input type="text" id="volunteer-name-dog-walker-modal" name="volunteer-name" class="form-input" placeholder="Enter your full name" value="<?php echo $prefill_volunteer_name; ?>" <?php if ($is_user_logged_in_volunteer) echo 'readonly'; ?> required />
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-email-dog-walker-modal">Email Address:</label>
            <input type="email" id="volunteer-email-dog-walker-modal" name="volunteer-email" class="form-input" placeholder="Enter your email address" value="<?php echo $prefill_volunteer_email; ?>" <?php if ($is_user_logged_in_volunteer) echo 'readonly'; ?> required />
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-skills-dog-walker-modal">Skills and Experience:</label>
            <textarea id="volunteer-skills-dog-walker-modal" name="volunteer-skills" class="form-input" placeholder="Describe any relevant skills or experience"></textarea>
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-availability-dog-walker-modal">Availability:</label>
            <textarea id="volunteer-availability-dog-walker-modal" name="volunteer-availability" class="form-input" placeholder="What days and times are you available?"></textarea>
          </div>
          <div class="form-button-container">
            <button type="submit" class="form-button">
              <span class="truncate">Submit Application</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Event Helper Modal -->
    <div id="event-helper-modal" class="modal" style="display: none;">
      <div class="modal-content">
        <span class="close-button">&times;</span>
        <h2>Volunteer Application</h2>
        <form id="event-helper-form" method="POST" action="volunteer.php">
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-role-event-helper-modal">Applying for:</label>
            <input type="text" id="volunteer-role-event-helper-modal" name="volunteer-role" class="form-input" readonly value="Event Helper" />
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-name-event-helper-modal">Full Name:</label>
            <input type="text" id="volunteer-name-event-helper-modal" name="volunteer-name" class="form-input" placeholder="Enter your full name" value="<?php echo $prefill_volunteer_name; ?>" <?php if ($is_user_logged_in_volunteer) echo 'readonly'; ?> required />
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-email-event-helper-modal">Email Address:</label>
            <input type="email" id="volunteer-email-event-helper-modal" name="volunteer-email" class="form-input" placeholder="Enter your email address" value="<?php echo $prefill_volunteer_email; ?>" <?php if ($is_user_logged_in_volunteer) echo 'readonly'; ?> required />
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-skills-event-helper-modal">Skills and Experience:</label>
            <textarea id="volunteer-skills-event-helper-modal" name="volunteer-skills" class="form-input" placeholder="Describe any relevant skills or experience"></textarea>
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-availability-event-helper-modal">Availability:</label>
            <textarea id="volunteer-availability-event-helper-modal" name="volunteer-availability" class="form-input" placeholder="What days and times are you available?"></textarea>
          </div>
          <div class="form-button-container">
            <button type="submit" class="form-button">
              <span class="truncate">Submit Application</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Foster Parent Modal -->
    <div id="foster-parent-modal" class="modal" style="display: none;">
      <div class="modal-content">
        <span class="close-button">&times;</span>
        <h2>Volunteer Application</h2>
        <form id="foster-parent-form" method="POST" action="volunteer.php">
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-role-foster-parent-modal">Applying for:</label>
            <input type="text" id="volunteer-role-foster-parent-modal" name="volunteer-role" class="form-input" readonly value="Foster Parent" />
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-name-foster-parent-modal">Full Name:</label>
            <input type="text" id="volunteer-name-foster-parent-modal" name="volunteer-name" class="form-input" placeholder="Enter your full name" value="<?php echo $prefill_volunteer_name; ?>" <?php if ($is_user_logged_in_volunteer) echo 'readonly'; ?> required />
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-email-foster-parent-modal">Email Address:</label>
            <input type="email" id="volunteer-email-foster-parent-modal" name="volunteer-email" class="form-input" placeholder="Enter your email address" value="<?php echo $prefill_volunteer_email; ?>" <?php if ($is_user_logged_in_volunteer) echo 'readonly'; ?> required />
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-skills-foster-parent-modal">Skills and Experience:</label>
            <textarea id="volunteer-skills-foster-parent-modal" name="volunteer-skills" class="form-input" placeholder="Describe any relevant skills or experience"></textarea>
          </div>
          <div class="application-form-popup-field">
            <label class="form-label" for="volunteer-availability-foster-parent-modal">Availability:</label>
            <textarea id="volunteer-availability-foster-parent-modal" name="volunteer-availability" class="form-input" placeholder="What days and times are you available?"></textarea>
          </div>
          <div class="form-button-container">
            <button type="submit" class="form-button">
              <span class="truncate">Submit Application</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <script src="js/volunteer.js"></script>
    <script src="js/header.js"></script>
  </body>
</html>