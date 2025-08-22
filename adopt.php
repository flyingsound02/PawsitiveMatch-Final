<?php
require_once __DIR__ . '/includes/database.php';

if (isset($_GET['action']) && $_GET['action'] == 'filter_pets') {
    header('Content-Type: application/json');
    // $db_filter = new mysqli(DB_SERVER_AJAX, DB_USERNAME_AJAX, DB_PASSWORD_AJAX, DB_NAME_AJAX); // Removed

    if ($conn->connect_error) { // Using $conn
        echo json_encode(['error' => 'Database connection failed']);
        exit;
    }

    $species_filter = isset($_GET['species']) ? $conn->real_escape_string($_GET['species']) : ''; // Using $conn
    $size_filter = isset($_GET['size']) ? $conn->real_escape_string($_GET['size']) : ''; // Using $conn
    $gender_filter = isset($_GET['gender']) ? $conn->real_escape_string($_GET['gender']) : ''; // Using $conn
    $breed_filter = isset($_GET['breed']) ? $conn->real_escape_string($_GET['breed']) : ''; // Using $conn

    $sql = "SELECT pet_id, name, species, breed, age, primary_image_url, size, gender, adoption_status FROM pets WHERE adoption_status = 'Available'";
    $params = [];
    $types = "";

    if (!empty($species_filter)) {
        $sql .= " AND species = ?";
        $params[] = $species_filter;
        $types .= "s";
    }
    if (!empty($size_filter)) {
        $sql .= " AND size = ?";
        $params[] = $size_filter;
        $types .= "s";
    }
    if (!empty($gender_filter)) {
        $sql .= " AND gender = ?";
        $params[] = $gender_filter;
        $types .= "s";
    }
    if (!empty($breed_filter)) {
        $sql .= " AND breed = ?";
        $params[] = $breed_filter;
        $types .= "s";
    }

    $stmt = $conn->prepare($sql); // Using $conn
    if ($stmt) {
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params); 
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $pets_data = [];
        while ($row = $result->fetch_assoc()) {
            $pets_data[] = $row;
        }
        echo json_encode($pets_data);
        $stmt->close();
    } else {
        echo json_encode(['error' => 'Query failed: ' . $conn->error, 'sql' => $sql]); // Using $conn
    }
    // $db_filter->close(); // Removed, $conn is managed globally
    exit;
}
?>
<?php
if (session_status() == PHP_SESSION_NONE) { 
    session_start();
}
$prefill_adopt_name = '';
$prefill_adopt_email = '';
$is_user_logged_in_adopt = false;

if (isset($_SESSION['user_loggedin']) && $_SESSION['user_loggedin'] === true) {
    $is_user_logged_in_adopt = true;
    $prefill_adopt_name = isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : (isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '');
    $prefill_adopt_email = isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '';
}

$php_adoption_feedback = ''; 

// Database connection details are now in includes/database.php, which is included at the top.
// define('DB_SERVER', 'localhost'); // Removed
// define('DB_USERNAME', 'root'); // Removed
// define('DB_PASSWORD', ''); // Removed
// define('DB_NAME', 'pawsitive_match_db'); // Removed

// Initialize database connection is now handled by includes/database.php
// $db_adopt = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME); // Removed

if ($conn->connect_error) { // Using $conn
    error_log("Connection failed: " . $conn->connect_error); // Using $conn
    $php_adoption_feedback = '<div style="padding: 10px; margin-bottom: 15px; border: 1px solid red; color: red; background-color: #f0f0f0;">Database connection error. Please try again later.</div>';
}

// Handle adoption application form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_adoption_application'])) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start(); // Ensure session is started if not already
    }

    if (!isset($_SESSION['user_loggedin']) || $_SESSION['user_loggedin'] !== true) {
        $_SESSION['login_message'] = "Please log in to submit an adoption application.";
        $_SESSION['redirect_to_url'] = $_SERVER['REQUEST_URI'];
        header("Location: login.php");
        exit;
    }
    $user_id_to_insert = (int)$_SESSION['user_id']; 

    if (!$conn->connect_error) { // Using $conn
        // Sanitize and retrieve form data
        $pet_id = isset($_POST['pet_id']) ? (int)$_POST['pet_id'] : 0; 

        if ($is_user_logged_in_adopt) {
            $applicant_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : $_SESSION['username'];
        } else {
            $applicant_name = $conn->real_escape_string(trim($_POST['applicant_name'])); // Using $conn
        }
      
        $errors = [];

        if (empty($pet_id)) {
            $errors[] = "Pet ID is missing. Cannot submit application.";
        }
        if (empty($applicant_name)) {
            $errors[] = "Your name is required.";
        }
        $applicant_email_from_form = $conn->real_escape_string(trim($_POST['applicant_email'])); // Using $conn
        if (empty($applicant_email_from_form)) {
            $errors[] = "Your email is required (for contact purposes).";
        } elseif (!filter_var($applicant_email_from_form, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format (for contact purposes).";
        }

        if (empty($errors)) {
            $pet_check_sql = "SELECT pet_id FROM pets WHERE pet_id = ?";
            if ($pet_stmt = $conn->prepare($pet_check_sql)) { // Using $conn
                $pet_stmt->bind_param("i", $pet_id); 
                $pet_stmt->execute();
                $pet_stmt->store_result();
                if ($pet_stmt->num_rows == 0) {
                    $errors[] = "Invalid Pet ID. Application cannot be submitted.";
                }
                $pet_stmt->close();
            } else {
                $errors[] = "Error verifying pet. Application cannot be submitted.";
            }
        }

        if (empty($errors) && !is_null($user_id_to_insert) && !empty($pet_id)) { // Ensure user_id and pet_id are valid before this check
            $check_app_sql = "SELECT application_id FROM adoption_applications WHERE user_id = ? AND animal_id = ?";
            if ($check_stmt = $conn->prepare($check_app_sql)) { // Using $conn
                $check_stmt->bind_param("ii", $user_id_to_insert, $pet_id);
                $check_stmt->execute();
                $check_stmt->store_result();
                if ($check_stmt->num_rows > 0) {
                    $errors[] = "You have already applied for this pet.";
                }
                $check_stmt->close();
            } else {
                $errors[] = "Error checking existing applications. Please try again.";
                error_log("Error preparing statement to check existing applications: " . $conn->error); // Using $conn
            }
        }

        if (empty($errors)) {
            $sql = "INSERT INTO adoption_applications (user_id, animal_id, applicant_name, application_date, status)
                    VALUES (?, ?, ?, NOW(), 'Pending')";
            if ($stmt = $conn->prepare($sql)) { // Using $conn
                $stmt->bind_param("iis", $user_id_to_insert, $pet_id, $applicant_name);
                if ($stmt->execute()) {
                    $_SESSION['adoption_form_feedback'] = json_encode([
                        'type' => 'success',
                        'message' => 'Your adoption application for Pet ID ' . htmlspecialchars($pet_id) . ' has been submitted successfully! We will contact you soon.'
                    ]);
                } else {
                    $errors[] = "Could not submit your application due to a database error: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $errors[] = "Database error preparing application: " . $conn->error; // Using $conn
            }
        }

        if (!empty($errors)) {
            $_SESSION['adoption_form_feedback'] = json_encode(['type' => 'error', 'message' => implode(' ', $errors)]);
        }

        header("Location: adopt.php");
        exit();
    }
}

// Fetch feedback from session
if (isset($_SESSION['adoption_form_feedback'])) {
    $feedback_data = json_decode($_SESSION['adoption_form_feedback'], true);
    if ($feedback_data) {
        $alert_type = $feedback_data['type'] === 'success' ? 'green' : 'red';
        $php_adoption_feedback = '<div id="adoption-feedback-alert" style="padding: 10px; margin-bottom: 15px; border: 1px solid ' . $alert_type . '; color: ' . $alert_type . '; background-color: #f0f0f0;">' . htmlspecialchars($feedback_data['message']) . '</div>';
    }
    unset($_SESSION['adoption_form_feedback']);
}

// Fetch unique breeds for the filter dropdown
$breeds = [];
if (!$conn->connect_error) { // Using $conn
    $breed_query_sql = "SELECT DISTINCT breed FROM pets WHERE breed IS NOT NULL AND breed != '' ORDER BY breed ASC";
    $breed_result = $conn->query($breed_query_sql); // Using $conn
    if ($breed_result) {
        while ($row = $breed_result->fetch_assoc()) {
            $breeds[] = $row['breed'];
        }
        $breed_result->free();
    } else {
        error_log("Failed to fetch breeds: " . $conn->error); // Using $conn
    }
}

// Fetch all pets for display
$pets = []; // Variable name kept as $pets for minimal changes in the loop below, but data is from 'pets'
if (!$conn->connect_error) { // Using $conn
    // Use pets table
    $pet_query = "SELECT pet_id, name, species, breed, age, primary_image_url, size, gender, adoption_status FROM pets WHERE adoption_status = 'Available'";
    $result = $conn->query($pet_query); // Using $conn
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $pets[] = $row;
        }
        $result->free();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pawsitive Match - Adopt</title>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/adopt.css" />
    <link rel="stylesheet" href="css/footer.css" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link
      rel="stylesheet"
      as="style"
      onload="this.rel='stylesheet'"
      href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;700;900&family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap"
    />
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64," />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  </head>
  <body>
    <div class="design-root">
      <div class="layout-container">
        <?php include __DIR__ . '/templates/header.php'; ?>
        <div class="gap-1 px-6 flex flex-1 justify-center py-5">
          <div class="layout-content-container flex flex-col w-80">
            <h2 class="section-title">Filters</h2>
            <div class="flex max-w-[480px] flex-wrap items-end gap-4 px-4 py-3">
              <label class="flex flex-col min-w-40 flex-1">
                <p class="filter-label">Species</p>
                <select id="filter-species" class="filter-select">
                  <option value="">All</option>
                  <option value="Dog">Dog</option>
                  <option value="Cat">Cat</option>
                </select>
              </label>
            </div>
            <div class="flex max-w-[480px] flex-wrap items-end gap-4 px-4 py-3">
              <label class="flex flex-col min-w-40 flex-1">
                <p class="filter-label">Size</p>
                <select id="filter-size" class="filter-select">
                  <option value="">All</option>
                  <option value="Small">Small</option>
                  <option value="Medium">Medium</option>
                  <option value="Large">Large</option>
                </select>
              </label>
            </div>
            <div class="flex max-w-[480px] flex-wrap items-end gap-4 px-4 py-3">
              <label class="flex flex-col min-w-40 flex-1">
                <p class="filter-label">Gender</p>
                <select id="filter-gender" class="filter-select">
                  <option value="">All</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                </select>
              </label>
            </div>
            <div class="flex max-w-[480px] flex-wrap items-end gap-4 px-4 py-3">
              <label class="flex flex-col min-w-40 flex-1">
                <p class="filter-label">Breed</p>
                <select id="filter-breed" class="filter-select">
                  <option value="">All Breeds</option>
                  <?php if (!empty($breeds)): ?>
                      <?php foreach ($breeds as $breed_name): ?>
                          <option value="<?php echo htmlspecialchars($breed_name); ?>"><?php echo htmlspecialchars($breed_name); ?></option>
                      <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </label>
            </div>
          </div>
          <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
            <div class="flex flex-wrap justify-between gap-3 p-4 items-center">
              <p class="section-heading">Adopt a Pet</p>
            </div>
            <?php if (!empty($php_adoption_feedback)): ?>
                <?php echo $php_adoption_feedback; ?>
            <?php endif; ?>
            <div id="pet-listing-container">
              <?php foreach ($pets as $pet): ?>
                <div class="pet-card" data-pet-id="<?php echo htmlspecialchars($pet['pet_id']); ?>">
                  <div
                    class="pet-image"
                    style="background-image: url('<?php echo htmlspecialchars($pet['primary_image_url']); ?>');"
                  ></div>
                  <div class="pet-card-content">
                    <div class="pet-card-text-info">
                        <p class="pet-name"><?php echo htmlspecialchars($pet['name']); ?></p>
                        <p class="pet-info"><?php echo htmlspecialchars($pet['breed']); ?></p>
                        <p class="pet-info"><?php echo htmlspecialchars($pet['age'] . ' years'); ?></p>
                    </div>
                    <button class="view-details-button">View Details</button>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <?php include __DIR__ . '/templates/footer.php'; ?>

        <!-- Animal Details Modal -->
        <div id="animal-details-modal" class="modal">
          <div class="modal-content">
            <span class="close-button">×</span>
            <div class="gap-1 px-6 flex flex-1 justify-center py-5">
              <div class="layout-content-container flex flex-col max-w-[920px] flex-1">
                <div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-3 p-4">
                  <div class="flex flex-col gap-3">
                    <div
                      class="pet-image-modal w-full bg-center bg-no-repeat aspect-square bg-cover rounded-xl"
                      id="modal-primary-image"
                    ></div>
                  </div>
                  <div class="flex flex-col gap-3">
                    <div
                      class="pet-image-modal w-full bg-center bg-no-repeat aspect-square bg-cover rounded-xl"
                      id="modal-secondary-image-1"
                    ></div>
                  </div>
                  <div class="flex flex-col gap-3">
                    <div
                      class="pet-image-modal w-full bg-center bg-no-repeat aspect-square bg-cover rounded-xl"
                      id="modal-secondary-image-2"
                    ></div>
                  </div>
                </div>
                <div class="pb-3">
                  <div class="tab-container flex border-b border-[#e7d6d0] px-4 gap-8">
                    <a class="tab active flex flex-col items-center justify-center border-b-[3px] pb-[13px] pt-4" data-tab-target="#medical-history-content">
                      <p class="text-sm font-bold leading-normal tracking-[0.015em]">Medical History</p>
                    </a>
                    <a class="tab flex flex-col items-center justify-center border-b-[3px] border-b-transparent pb-[13px] pt-4" data-tab-target="#behavioral-notes-content">
                      <p class="text-sm font-bold leading-normal tracking-[0.015em]">Behavioral Notes</p>
                    </a>
                    <a class="tab flex flex-col items-center justify-center border-b-[3px] border-b-transparent pb-[13px] pt-4" data-tab-target="#foster-reviews-content">
                      <p class="text-sm font-bold leading-normal tracking-[0.015em]">Foster Reviews</p>
                    </a>
                  </div>
                </div>
                <div id="medical-history-content" class="tab-content-pane active">
                  <h3 class="text-[#1b110e] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">Vaccination Records</h3>
                  <div class="px-4 py-3 @container">
                    <div class="flex overflow-hidden rounded-xl border border-[#e7d6d0] bg-[#fcf9f8]">
                      <table class="table flex-1">
                        <thead>
                          <tr class="bg-[#fcf9f8]">
                            <th class="px-4 py-3 text-left text-[#1b110e] w-[400px] text-sm font-medium leading-normal">Vaccine</th>
                            <th class="px-4 py-3 text-left text-[#1b110e] w-[400px] text-sm font-medium leading-normal">Date</th>
                            <th class="px-4 py-3 text-left text-[#1b110e] w-[400px] text-sm font-medium leading-normal">Administered By</th>
                          </tr>
                        </thead>
                        <tbody id="modal-vaccination-records">
                          <!-- Vaccination records will be populated via JavaScript -->
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <h3 class="text-[#1b110e] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">Allergy Information</h3>
                  <p id="modal-allergy-info" class="text-[#1b110e] text-base font-normal leading-normal pb-3 pt-1 px-4"></p>
                  <h3 class="text-[#1b110e] text-lg font-bold leading-tight tracking-[-0.015em] px-4 pb-2 pt-4">Medication History</h3>
                  <p id="modal-medication-info" class="text-[#1b110e] text-base font-normal leading-normal pb-3 pt-1 px-4"></p>
                </div>
                <div id="behavioral-notes-content" class="tab-content-pane" style="padding:16px;">
                  <h3 class="text-[#1b110e] text-lg font-bold leading-tight tracking-[-0.015em] pb-2 pt-0">Behavioral Notes</h3>
                  <p class="text-[#1b110e] text-base font-normal leading-normal">Detailed behavioral observations will be available here. (Placeholder)</p>
                </div>
                <div id="foster-reviews-content" class="tab-content-pane" style="padding:16px;">
                  <h3 class="text-[#1b110e] text-lg font-bold leading-tight tracking-[-0.015em] pb-2 pt-0">Foster Reviews</h3>
                  <p class="text-[#1b110e] text-base font-normal leading-normal">Insights from foster parents will be shared here. (Placeholder)</p>
                </div>
              </div>
              <div class="layout-content-container flex flex-col w-[360px]">
                <h1 id="modal-pet-name" class="text-[#1b110e] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 text-left pb-3 pt-5"></h1>
                <p id="modal-pet-breed" class="text-[#1b110e] text-base font-normal leading-normal pb-3 pt-1 px-4"></p>
                <div class="p-4 grid grid-cols-[20%_1fr] gap-x-6">
                  <div class="col-span-2 grid grid-cols-subgrid border-t border-t-[#e7d6d0] py-5">
                    <p class="text-[#99624d] text-sm font-normal leading-normal">Species</p>
                    <p id="modal-pet-species" class="text-[#1b110e] text-sm font-normal leading-normal"></p>
                  </div>
                  <div class="col-span-2 grid grid-cols-subgrid border-t border-t-[#e7d6d0] py-5">
                    <p class="text-[#99624d] text-sm font-normal leading-normal">Age</p>
                    <p id="modal-pet-age" class="text-[#1b110e] text-sm font-normal leading-normal"></p>
                  </div>
                  <div class="col-span-2 grid grid-cols-subgrid border-t border-t-[#e7d6d0] py-5">
                    <p class="text-[#99624d] text-sm font-normal leading-normal">Gender</p>
                    <p id="modal-pet-gender" class="text-[#1b110e] text-sm font-normal leading-normal"></p>
                  </div>
                  <div class="col-span-2 grid grid-cols-subgrid border-t border-t-[#e7d6d0] py-5">
                    <p class="text-[#99624d] text-sm font-normal leading-normal">Size</p>
                    <p id="modal-pet-size" class="text-[#1b110e] text-sm font-normal leading-normal"></p>
                  </div>
                  <div class="col-span-2 grid grid-cols-subgrid border-t border-t-[#e7d6d0] py-5">
                    <p class="text-[#99624d] text-sm font-normal leading-normal">Adoption Status</p>
                    <p id="modal-pet-status" class="text-[#1b110e] text-sm font-normal leading-normal"></p>
                  </div>
                  <div class="col-span-2 grid grid-cols-subgrid border-t border-t-[#e7d6d0] py-5">
                    <p class="text-[#99624d] text-sm font-normal leading-normal">Breed</p>
                    <p id="modal-pet-breed-detail" class="text-[#1b110e] text-sm font-normal leading-normal"></p>
                  </div>
                </div>
                <p id="modal-pet-description" class="text-[#1b110e] text-base font-normal leading-normal pb-3 pt-1 px-4"></p>
                <hr class="my-4">
                <h4 class="text-md font-semibold mb-2 px-4">Apply to Adopt <span id="modal-adopt-pet-name"></span></h4>
                <form id="adoption-application-form" method="POST" action="adopt.php" class="px-4">
                  <input type="hidden" name="pet_id" id="modal-input-pet-id" value="">
                  <div class="mb-3">
                    <label for="applicant_name" class="form-label block text-sm font-medium text-gray-700">Full Name:</label>
                    <input type="text" name="applicant_name" id="applicant_name" class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" value="<?php echo $prefill_adopt_name; ?>" <?php if ($is_user_logged_in_adopt) echo 'readonly'; ?> required>
                  </div>
                  <div class="mb-3">
                    <label for="applicant_email" class="form-label block text-sm font-medium text-gray-700">Email Address:</label>
                    <input type="email" name="applicant_email" id="applicant_email" class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" value="<?php echo $prefill_adopt_email; ?>" <?php if ($is_user_logged_in_adopt) echo 'readonly'; ?> required>
                  </div>
                  <div class="mb-3">
                    <label for="applicant_phone" class="form-label block text-sm font-medium text-gray-700">Phone Number (Optional):</label>
                    <input type="tel" name="applicant_phone" id="applicant_phone" class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                  </div>
                  <div class="mb-3">
                    <label for="applicant_address" class="form-label block text-sm font-medium text-gray-700">Address (Optional):</label>
                    <textarea name="applicant_address" id="applicant_address" rows="3" class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                  </div>
                  <div class="mb-3">
                    <label for="application_message" class="form-label block text-sm font-medium text-gray-700">Why do you want to adopt? (Optional):</label>
                    <textarea name="application_message" id="application_message" rows="3" class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                  </div>
                  <div class="flex px-4 py-3">
                    <button
                      type="submit" name="submit_adoption_application"
                      class="submit-button flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-full h-10 px-4 flex-1 bg-[#ec6a36] text-[#fcf9f8] text-sm font-bold leading-normal tracking-[0.015em]"
                    >
                      <span class="truncate">Submit Application</span>
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script src="js/adopt.js"></script>
    <script src="js/header.js"></script>
  </body>
</html>
<?php
// Close database connection - $conn is managed by includes/database.php or globally.
// if ($db_adopt) { // Removed
//    $db_adopt->close(); // Removed
// }
?>