<?php
require_once 'includes/database.php';
header('Content-Type: application/json');

// Database connection details are now in includes/database.php
// define('DB_SERVER', 'localhost'); // Removed
// define('DB_USERNAME', 'root'); // Removed
// define('DB_PASSWORD', ''); // Removed
// define('DB_NAME', 'pawsitive_match_db'); // Removed

// $db = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME); // Removed

if ($conn->connect_error) { // Using $conn
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

$pet_id = isset($_GET['pet_id']) ? (int)$_GET['pet_id'] : 0;

if ($pet_id <= 0) {
    echo json_encode(['error' => 'Invalid pet ID']);
    exit();
}

// Fetch pet details
$pet_query = "SELECT pet_id, name, species, breed, age, gender, size, description, primary_image_url, secondary_image_url_1, secondary_image_url_2, adoption_status
              FROM pets WHERE pet_id = ?";
if ($stmt = $conn->prepare($pet_query)) { // Using $conn
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pet_details_row = $result->fetch_assoc(); 
    $stmt->close();
} else {
    echo json_encode(['error' => 'Failed to prepare pet query']);
    exit();
}

if (!$pet_details_row) { 
    echo json_encode(['error' => 'Pet not found']);
    exit();
}

// Fetch vaccination records (medical_history)
$medical_history = [];
$vacc_query = "SELECT record_id, vaccine_name, administration_date, administered_by FROM pet_medical_history WHERE pet_id = ?";
if ($stmt = $conn->prepare($vacc_query)) { // Using $conn
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $medical_history[] = $row;
    }
    $stmt->close();
}

// Fetch behavioral notes
$behavioral_notes = [];
$behavioral_query = "SELECT note_id, note, recorded_date, recorded_by FROM pet_behavioral_notes WHERE pet_id = ? ORDER BY recorded_date DESC";
if ($stmt = $conn->prepare($behavioral_query)) { // Using $conn
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $behavioral_notes[] = $row;
    }
    $stmt->close();
}

// Fetch foster reviews
$foster_reviews = [];
$reviews_query = "SELECT review_id, review, review_date, reviewer_name FROM pet_foster_reviews WHERE pet_id = ? ORDER BY review_date DESC";
if ($stmt = $conn->prepare($reviews_query)) { // Using $conn
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $foster_reviews[] = $row;
    }
    $stmt->close();
}

// Fetch health info (allergy_info, medication_info)
$health_info_query = "SELECT info_id, allergy_info, medication_info FROM pet_health_info WHERE pet_id = ?";
$health_info_data = ['info_id' => null, 'allergy_info' => 'No allergy information available.', 'medication_info' => 'No medication information available.']; // Default
if ($stmt = $conn->prepare($health_info_query)) { // Using $conn
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $fetched_health_info = $result->fetch_assoc();
    if ($fetched_health_info) {
        $health_info_data = $fetched_health_info;
    }
    $stmt->close();
}

// $db->close(); // Removed, $conn is managed globally

// Combine all details into a single associative array for the response
$pet_details_row['vaccinations'] = $medical_history; 
$pet_details_row['allergy_info'] = $health_info_data['allergy_info'];
$pet_details_row['medication_info'] = $health_info_data['medication_info'];
$pet_details_row['behavioral_notes'] = $behavioral_notes;
$pet_details_row['foster_reviews'] = $foster_reviews;

echo json_encode($pet_details_row); // Return the combined details
?>