<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/auth_admin.php';
require_once 'includes/database.php'; // Changed from db_config.php

// $conn = new mysqli($db_host, $db_user, $db_pass, $db_name); // Removed, $conn is now from database.php
if ($conn->connect_error) { // This check might be redundant if database.php handles it thoroughly
    die("Connection failed: " . $conn->connect_error);
}

function html_escape($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function set_feedback($message, $type = 'success') {
    $_SESSION['feedback_message'] = ['text' => $message, 'type' => $type];
}

function display_feedback() {
    if (isset($_SESSION['feedback_message'])) {
        $message = $_SESSION['feedback_message'];
        echo '<div class="feedback ' . html_escape($message['type']) . '">' . html_escape($message['text']) . '</div>';
        unset($_SESSION['feedback_message']);
    }
}

function fetch_data($conn, $table_name) {
    $sql = "SELECT * FROM " . $conn->real_escape_string($table_name);
    $result = $conn->query($sql);
    $data = [];
    if ($result === false) {
        error_log("Query failed for table $table_name: " . $conn->error);
        return $data;
    }
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

function fetch_admins($conn) { return fetch_data($conn, "admins"); }
function fetch_pets($conn) { return fetch_data($conn, "pets"); }
function fetch_users($conn) { return fetch_data($conn, "users"); }
function fetch_adoption_applications($conn) { return fetch_data($conn, "adoption_applications"); }
function fetch_contact_messages($conn) { return fetch_data($conn, "contact_messages"); }
function fetch_pet_behavioral_notes($conn) { return fetch_data($conn, "pet_behavioral_notes"); }
function fetch_pet_foster_reviews($conn) { return fetch_data($conn, "pet_foster_reviews"); }
function fetch_pet_health_info($conn) { return fetch_data($conn, "pet_health_info"); }
function fetch_pet_medical_history($conn) { return fetch_data($conn, "pet_medical_history"); }
function fetch_volunteer_applications($conn) { return fetch_data($conn, "volunteer_applications"); }
function fetch_volunteer_roles($conn) { return fetch_data($conn, "volunteer_roles"); }

// CRUD Operations
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // Add Admin
    if ($action == 'add_admin') {
        if (!empty($_POST['username']) && !empty($_POST['password_hash']) && !empty($_POST['email'])) {
            $username = $_POST['username'];
            $password_hash = password_hash($_POST['password_hash'], PASSWORD_DEFAULT);
            $email = $_POST['email'];
            $full_name = $_POST['full_name'] ?? null;

            $stmt = $conn->prepare("INSERT INTO admins (username, password, email, full_name) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $password_hash, $email, $full_name);
            if ($stmt->execute()) {
                set_feedback("Admin added successfully.");
            } else {
                set_feedback("Error adding admin: " . $stmt->error, "error");
            }
            $stmt->close();
        } else {
            set_feedback("Username, password, and email are required.", "error");
        }
        header("Location: admin_dashboard.php#admins");
        exit;
    }

    // Update Admin
    elseif ($action == 'update_admin') {
        if (!empty($_POST['admin_id']) && !empty($_POST['username']) && !empty($_POST['email'])) {
            $admin_id = (int)$_POST['admin_id'];
            $username = $_POST['username'];
            $email = $_POST['email'];
            $full_name = $_POST['full_name'] ?? null;

            $stmt = $conn->prepare("UPDATE admins SET username = ?, email = ?, full_name = ? WHERE admin_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_admin: " . $conn->error);
                set_feedback("Error preparing admin update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("sssi", $username, $email, $full_name, $admin_id)) {
                    error_log("Binding parameters failed for update_admin: " . $stmt->error);
                    set_feedback("Error binding parameters for admin update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Admin updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("Admin data submitted, but no changes were made in the database. (Possible reason: Admin not found with ID {$admin_id} or data was the same).", "warning");
                            error_log("Admin update for ID {$admin_id} resulted in 0 affected rows. Data: username={$username}, email={$email}, full_name={$full_name}");
                        }
                    } else {
                        set_feedback("Error updating admin: " . $stmt->error, "error");
                        error_log("Admin update failed for ID {$admin_id}: " . $stmt->error . ". Data: username={$username}, email={$email}, full_name={$full_name}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required fields missing for admin update (ID, username, email).", "error");
        }
        header("Location: admin_dashboard.php#admins");
        exit;
    }

    // Delete Admin
    elseif ($action == 'delete_admin') {
        if (!empty($_POST['admin_id'])) {
            $admin_id = $_POST['admin_id'];
            $stmt = $conn->prepare("DELETE FROM admins WHERE admin_id = ?");
            $stmt->bind_param("i", $admin_id);
            if ($stmt->execute()) {
                set_feedback("Admin deleted successfully.");
            } else {
                set_feedback("Error deleting admin: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#admins");
        exit;
    }

    // Add Pet
    elseif ($action == 'add_pet') {
        if (!empty($_POST['name']) && !empty($_POST['species']) && !empty($_POST['breed'])) {
            $name = $_POST['name'];
            $species = $_POST['species'];
            $breed = $_POST['breed'];
            $age = !empty($_POST['age']) ? $_POST['age'] : null;
            $gender = $_POST['gender'] ?? null;
            $size = $_POST['size'] ?? null;
            $description = $_POST['description'] ?? null;
            $adoption_status = $_POST['adoption_status'] ?? 'Available';
            $primary_image_url = $_POST['primary_image_url'] ?? null;

            $stmt = $conn->prepare("INSERT INTO pets (name, species, breed, age, gender, size, description, adoption_status, primary_image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssisssss", $name, $species, $breed, $age, $gender, $size, $description, $adoption_status, $primary_image_url);
            if ($stmt->execute()) {
                set_feedback("Pet added successfully.");
            } else {
                set_feedback("Error adding pet: " . $stmt->error, "error");
            }
            $stmt->close();
        } else {
            set_feedback("Name, species, and breed are required.", "error");
        }
        header("Location: admin_dashboard.php#pets");
        exit;
    }

    // Update Pet
    elseif ($action == 'update_pet') {
        if (!empty($_POST['pet_id'])) {
            $pet_id = (int)$_POST['pet_id']; 
            $name = $_POST['name'] ?? '';
            $species = $_POST['species'] ?? '';
            $breed = $_POST['breed'] ?? '';
            $age_input = $_POST['age'] ?? null;
            $age = ($age_input === '' || $age_input === null) ? null : (int)$age_input;

            $gender = $_POST['gender'] ?? null;
            $size = $_POST['size'] ?? null;
            $description = $_POST['description'] ?? null;
            $adoption_status = $_POST['adoption_status'] ?? 'Available';
            $primary_image_url = $_POST['primary_image_url'] ?? null;

            $stmt = $conn->prepare("UPDATE pets SET name = ?, species = ?, breed = ?, age = ?, gender = ?, size = ?, description = ?, adoption_status = ?, primary_image_url = ? WHERE pet_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_pet: " . $conn->error);
                set_feedback("Error preparing pet update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("sssisssssi", $name, $species, $breed, $age, $gender, $size, $description, $adoption_status, $primary_image_url, $pet_id)) {
                    error_log("Binding parameters failed for update_pet: " . $stmt->error);
                    set_feedback("Error binding parameters for pet update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Pet updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("Pet data submitted, but no changes were made in the database. (Possible reason: Pet not found with ID {$pet_id} or data was the same).", "warning");
                            error_log("Pet update for ID {$pet_id} resulted in 0 affected rows. Data: name={$name}, species={$species}, breed={$breed}, age={$age}, gender={$gender}, size={$size}, description={$description}, adoption_status={$adoption_status}, primary_image_url={$primary_image_url}");
                        }
                    } else {
                        set_feedback("Error updating pet: " . $stmt->error, "error");
                        error_log("Pet update failed for ID {$pet_id}: " . $stmt->error . ". Data: name={$name}, species={$species}, breed={$breed}, age={$age}, gender={$gender}, size={$size}, description={$description}, adoption_status={$adoption_status}, primary_image_url={$primary_image_url}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Pet ID is required for update.", "error");
        }
        header("Location: admin_dashboard.php#pets");
        exit;
    }

    // Delete Pet
    elseif ($action == 'delete_pet') {
        if (!empty($_POST['pet_id'])) {
            $pet_id = $_POST['pet_id'];
            $stmt = $conn->prepare("DELETE FROM pets WHERE pet_id = ?");
            $stmt->bind_param("i", $pet_id);
            if ($stmt->execute()) {
                set_feedback("Pet deleted successfully.");
            } else {
                set_feedback("Error deleting pet: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#pets");
        exit;
    }

    // Add User
    elseif ($action == 'add_user') {
        if (!empty($_POST['username']) && !empty($_POST['password_hash']) && !empty($_POST['email'])) {
            $username = $_POST['username'];
            $password_hash = password_hash($_POST['password_hash'], PASSWORD_DEFAULT);
            $email = $_POST['email'];
            $full_name = $_POST['full_name'] ?? null;

            $stmt = $conn->prepare("INSERT INTO users (username, password, email, full_name, registration_date) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssss", $username, $password_hash, $email, $full_name);
            if ($stmt->execute()) {
                set_feedback("User added successfully.");
            } else {
                set_feedback("Error adding user: " . $stmt->error, "error");
            }
            $stmt->close();
        } else {
            set_feedback("Username, password, and email are required.", "error");
        }
        header("Location: admin_dashboard.php#users");
        exit;
    }

    // Update User
    elseif ($action == 'update_user') {
        if (!empty($_POST['user_id']) && !empty($_POST['username']) && !empty($_POST['email'])) {
            $user_id = (int)$_POST['user_id'];
            $username = $_POST['username'];
            $email = $_POST['email'];
            $full_name = $_POST['full_name'] ?? null;

            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, full_name = ? WHERE user_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_user: " . $conn->error);
                set_feedback("Error preparing user update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("sssi", $username, $email, $full_name, $user_id)) {
                    error_log("Binding parameters failed for update_user: " . $stmt->error);
                    set_feedback("Error binding parameters for user update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("User updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("User data submitted, but no changes were made. (Possible reason: User not found with ID {$user_id} or data was the same).", "warning");
                            error_log("User update for ID {$user_id} resulted in 0 affected rows. Data: username={$username}, email={$email}, full_name={$full_name}");
                        }
                    } else {
                        set_feedback("Error updating user: " . $stmt->error, "error");
                        error_log("User update failed for ID {$user_id}: " . $stmt->error . ". Data: username={$username}, email={$email}, full_name={$full_name}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required fields missing for user update (ID, username, email).", "error");
        }
        header("Location: admin_dashboard.php#users");
        exit;
    }

    // Delete User
    elseif ($action == 'delete_user') {
        if (!empty($_POST['user_id'])) {
            $user_id = $_POST['user_id'];
            $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            if ($stmt->execute()) {
                set_feedback("User deleted successfully.");
            } else {
                set_feedback("Error deleting user: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#users");
        exit;
    }

    // Update Adoption Application
    elseif ($action == 'update_adoption_application') {
        if (!empty($_POST['application_id']) && !empty($_POST['status'])) {
            $application_id = (int)$_POST['application_id'];
            $status = $_POST['status'];

            $stmt = $conn->prepare("UPDATE adoption_applications SET status = ?, updated_at = NOW() WHERE application_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_adoption_application: " . $conn->error);
                set_feedback("Error preparing adoption application update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("si", $status, $application_id)) {
                    error_log("Binding parameters failed for update_adoption_application: " . $stmt->error);
                    set_feedback("Error binding parameters for adoption application update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Adoption application updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("Adoption application data submitted, but no changes were made. (Possible reason: Application not found with ID {$application_id} or status was the same).", "warning");
                            error_log("Adoption application update for ID {$application_id} resulted in 0 affected rows. Data: status={$status}");
                        }
                    } else {
                        set_feedback("Error updating adoption application: " . $stmt->error, "error");
                        error_log("Adoption application update failed for ID {$application_id}: " . $stmt->error . ". Data: status={$status}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required fields missing for adoption application update (ID, status).", "error");
        }
        header("Location: admin_dashboard.php#adoption_applications");
        exit;
    }

    // Delete Adoption Application
    elseif ($action == 'delete_adoption_application') {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM adoption_applications WHERE application_id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                set_feedback("Adoption application deleted successfully.");
            } else {
                set_feedback("Error deleting adoption application: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#adoption_applications");
        exit;
    }

    // Add Volunteer Role
    elseif ($action == 'add_volunteer_role') {
        if (!empty($_POST['role_name'])) {
            $role_name = $_POST['role_name'];
            $description = $_POST['description'] ?? null;

            $stmt = $conn->prepare("INSERT INTO volunteer_roles (role_name, description) VALUES (?, ?)");
            $stmt->bind_param("ss", $role_name, $description);
            if ($stmt->execute()) {
                set_feedback("Volunteer role added successfully.");
            } else {
                set_feedback("Error adding volunteer role: " . $stmt->error, "error");
            }
            $stmt->close();
        } else {
            set_feedback("Role name is required.", "error");
        }
        header("Location: admin_dashboard.php#volunteer_roles");
        exit;
    }

    // Update Volunteer Role
    elseif ($action == 'update_volunteer_role') {
        if (!empty($_POST['role_id']) && !empty($_POST['role_name'])) {
            $role_id = (int)$_POST['role_id'];
            $role_name = $_POST['role_name'];
            $description = $_POST['description'] ?? null;

            $stmt = $conn->prepare("UPDATE volunteer_roles SET role_name = ?, description = ? WHERE role_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_volunteer_role: " . $conn->error);
                set_feedback("Error preparing volunteer role update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("ssi", $role_name, $description, $role_id)) {
                    error_log("Binding parameters failed for update_volunteer_role: " . $stmt->error);
                    set_feedback("Error binding parameters for volunteer role update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Volunteer role updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("Volunteer role data submitted, but no changes were made. (Possible reason: Role not found with ID {$role_id} or data was the same).", "warning");
                            error_log("Volunteer role update for ID {$role_id} resulted in 0 affected rows. Data: role_name={$role_name}, description={$description}");
                        }
                    } else {
                        set_feedback("Error updating volunteer role: " . $stmt->error, "error");
                        error_log("Volunteer role update failed for ID {$role_id}: " . $stmt->error . ". Data: role_name={$role_name}, description={$description}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required fields missing for volunteer role update (ID, role_name).", "error");
        }
        header("Location: admin_dashboard.php#volunteer_roles");
        exit;
    }

    // Delete Volunteer Role
    elseif ($action == 'delete_volunteer_role') {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM volunteer_roles WHERE role_id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                set_feedback("Volunteer role deleted successfully.");
            } else {
                set_feedback("Error deleting volunteer role: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#volunteer_roles");
        exit;
    }

    // Add Pet Behavioral Note
    elseif ($action == 'add_pet_behavioral_note') {
        if (!empty($_POST['pet_id']) && !empty($_POST['note'])) {
            $pet_id = $_POST['pet_id'];
            $note = $_POST['note'];
            $recorded_date = $_POST['recorded_date'] ?? date('Y-m-d');
            $recorded_by = $_POST['recorded_by'] ?? 'Admin';

            $stmt = $conn->prepare("INSERT INTO pet_behavioral_notes (pet_id, note, recorded_date, recorded_by) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $pet_id, $note, $recorded_date, $recorded_by);
            if ($stmt->execute()) {
                set_feedback("Behavioral note added successfully.");
            } else {
                set_feedback("Error adding behavioral note: " . $stmt->error, "error");
            }
            $stmt->close();
        } else {
            set_feedback("Pet ID and note are required.", "error");
        }
        header("Location: admin_dashboard.php#pet_behavioral_notes");
        exit;
    }

    // Update Pet Behavioral Note
    elseif ($action == 'update_pet_behavioral_note') {
        if (!empty($_POST['note_id']) && isset($_POST['note'])) { 
            $note_id = (int)$_POST['note_id'];
            $note = $_POST['note'];
            $recorded_date = $_POST['recorded_date'] ?? date('Y-m-d');
            $recorded_by = $_POST['recorded_by'] ?? 'Admin';

            $stmt = $conn->prepare("UPDATE pet_behavioral_notes SET note = ?, recorded_date = ?, recorded_by = ? WHERE note_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_pet_behavioral_note: " . $conn->error);
                set_feedback("Error preparing behavioral note update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("sssi", $note, $recorded_date, $recorded_by, $note_id)) {
                    error_log("Binding parameters failed for update_pet_behavioral_note: " . $stmt->error);
                    set_feedback("Error binding parameters for behavioral note update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Behavioral note updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("Behavioral note data submitted, but no changes were made. (Possible reason: Note not found with ID {$note_id} or data was the same).", "warning");
                            error_log("Behavioral note update for ID {$note_id} resulted in 0 affected rows. Data: note='{$note}', recorded_date={$recorded_date}, recorded_by={$recorded_by}");
                        }
                    } else {
                        set_feedback("Error updating behavioral note: " . $stmt->error, "error");
                        error_log("Behavioral note update failed for ID {$note_id}: " . $stmt->error . ". Data: note='{$note}', recorded_date={$recorded_date}, recorded_by={$recorded_by}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required fields missing for behavioral note update (ID, note).", "error");
        }
        header("Location: admin_dashboard.php#pet_behavioral_notes");
        exit;
    }

    // Delete Pet Behavioral Note
    elseif ($action == 'delete_pet_behavioral_note') {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM pet_behavioral_notes WHERE note_id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                set_feedback("Behavioral note deleted successfully.");
            } else {
                set_feedback("Error deleting behavioral note: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#pet_behavioral_notes");
        exit;
    }

    // Update Pet Foster Review
    elseif ($action == 'update_pet_foster_review') {
        if (!empty($_POST['review_id']) && isset($_POST['review'])) { 
            $review_id = (int)$_POST['review_id'];
            $review = $_POST['review'];
            $review_date = $_POST['review_date'] ?? date('Y-m-d');
            $reviewer_name = $_POST['reviewer_name'] ?? 'Anonymous';

            $stmt = $conn->prepare("UPDATE pet_foster_reviews SET review = ?, review_date = ?, reviewer_name = ? WHERE review_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_pet_foster_review: " . $conn->error);
                set_feedback("Error preparing foster review update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("sssi", $review, $review_date, $reviewer_name, $review_id)) {
                    error_log("Binding parameters failed for update_pet_foster_review: " . $stmt->error);
                    set_feedback("Error binding parameters for foster review update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Foster review updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("Foster review data submitted, but no changes were made. (Possible reason: Review not found with ID {$review_id} or data was the same).", "warning");
                            error_log("Foster review update for ID {$review_id} resulted in 0 affected rows. Data: review='{$review}', review_date={$review_date}, reviewer_name={$reviewer_name}");
                        }
                    } else {
                        set_feedback("Error updating foster review: " . $stmt->error, "error");
                        error_log("Foster review update failed for ID {$review_id}: " . $stmt->error . ". Data: review='{$review}', review_date={$review_date}, reviewer_name={$reviewer_name}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required fields missing for foster review update (ID, review).", "error");
        }
        header("Location: admin_dashboard.php#pet_foster_reviews");
        exit;
    }

    // Delete Pet Foster Review
    elseif ($action == 'delete_pet_foster_review') {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM pet_foster_reviews WHERE review_id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                set_feedback("Foster review deleted successfully.");
            } else {
                set_feedback("Error deleting foster review: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#pet_foster_reviews");
        exit;
    }

    // Add Pet Health Info
    elseif ($action == 'add_pet_health_info') {
        if (!empty($_POST['pet_id'])) {
            $pet_id = $_POST['pet_id'];
            $allergy_info = $_POST['allergy_info'] ?? null;
            $medication_info = $_POST['medication_info'] ?? null;

            $stmt = $conn->prepare("INSERT INTO pet_health_info (pet_id, allergy_info, medication_info) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $pet_id, $allergy_info, $medication_info);
            if ($stmt->execute()) {
                set_feedback("Health info added successfully.");
            } else {
                set_feedback("Error adding health info: " . $stmt->error, "error");
            }
            $stmt->close();
        } else {
            set_feedback("Pet ID is required.", "error");
        }
        header("Location: admin_dashboard.php#pet_health_info");
        exit;
    }

    // Update Pet Health Info
    elseif ($action == 'update_pet_health_info') {
        if (!empty($_POST['info_id'])) {
            $info_id = (int)$_POST['info_id'];
            $allergy_info = $_POST['allergy_info'] ?? null; 
            $medication_info = $_POST['medication_info'] ?? null; 

            $stmt = $conn->prepare("UPDATE pet_health_info SET allergy_info = ?, medication_info = ? WHERE info_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_pet_health_info: " . $conn->error);
                set_feedback("Error preparing health info update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("ssi", $allergy_info, $medication_info, $info_id)) {
                    error_log("Binding parameters failed for update_pet_health_info: " . $stmt->error);
                    set_feedback("Error binding parameters for health info update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Health info updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            $check_stmt = $conn->prepare("SELECT info_id FROM pet_health_info WHERE info_id = ?");
                            $check_stmt->bind_param("i", $info_id);
                            $check_stmt->execute();
                            $check_stmt->store_result();
                            if ($check_stmt->num_rows > 0) {
                                set_feedback("Health info submitted, but no changes were made (data was the same or fields were empty).", "warning");
                                error_log("Health info update for ID {$info_id} resulted in 0 affected rows. Data: allergy_info='{$allergy_info}', medication_info='{$medication_info}'");
                            } else {
                                set_feedback("Health info update failed: Record not found with ID {$info_id}.", "error");
                                error_log("Health info update failed for ID {$info_id}: Record not found. Data: allergy_info='{$allergy_info}', medication_info='{$medication_info}'");
                            }
                            $check_stmt->close();
                        }
                    } else {
                        set_feedback("Error updating health info: " . $stmt->error, "error");
                        error_log("Health info update failed for ID {$info_id}: " . $stmt->error . ". Data: allergy_info='{$allergy_info}', medication_info='{$medication_info}'");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required field missing for health info update (ID).", "error");
        }
        header("Location: admin_dashboard.php#pet_health_info");
        exit;
    }

    // Delete Pet Health Info
    elseif ($action == 'delete_pet_health_info') {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM pet_health_info WHERE info_id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                set_feedback("Health info deleted successfully.");
            } else {
                set_feedback("Error deleting health info: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#pet_health_info");
        exit;
    }

    // Add Pet Medical History
    elseif ($action == 'add_pet_medical_history') {
        if (!empty($_POST['pet_id']) && !empty($_POST['vaccine_name'])) {
            $pet_id = $_POST['pet_id'];
            $vaccine_name = $_POST['vaccine_name'];
            $administration_date = $_POST['administration_date'] ?? date('Y-m-d');
            $administered_by = $_POST['administered_by'] ?? 'Unknown';

            $stmt = $conn->prepare("INSERT INTO pet_medical_history (pet_id, vaccine_name, administration_date, administered_by) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $pet_id, $vaccine_name, $administration_date, $administered_by);
            if ($stmt->execute()) {
                set_feedback("Medical history added successfully.");
            } else {
                set_feedback("Error adding medical history: " . $stmt->error, "error");
            }
            $stmt->close();
        } else {
            set_feedback("Pet ID and vaccine name are required.", "error");
        }
        header("Location: admin_dashboard.php#pet_medical_history");
        exit;
    }

    // Update Pet Medical History
    elseif ($action == 'update_pet_medical_history') {
        if (!empty($_POST['record_id']) && !empty($_POST['vaccine_name'])) {
            $record_id = (int)$_POST['record_id'];
            $vaccine_name = $_POST['vaccine_name'];
            $administration_date = $_POST['administration_date'] ?? date('Y-m-d');
            $administered_by = $_POST['administered_by'] ?? 'Unknown';

            $stmt = $conn->prepare("UPDATE pet_medical_history SET vaccine_name = ?, administration_date = ?, administered_by = ? WHERE record_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_pet_medical_history: " . $conn->error);
                set_feedback("Error preparing medical history update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("sssi", $vaccine_name, $administration_date, $administered_by, $record_id)) {
                    error_log("Binding parameters failed for update_pet_medical_history: " . $stmt->error);
                    set_feedback("Error binding parameters for medical history update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Medical history updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("Medical history data submitted, but no changes were made. (Possible reason: Record not found with ID {$record_id} or data was the same).", "warning");
                            error_log("Medical history update for ID {$record_id} resulted in 0 affected rows. Data: vaccine_name={$vaccine_name}, administration_date={$administration_date}, administered_by={$administered_by}");
                        }
                    } else {
                        set_feedback("Error updating medical history: " . $stmt->error, "error");
                        error_log("Medical history update failed for ID {$record_id}: " . $stmt->error . ". Data: vaccine_name={$vaccine_name}, administration_date={$administration_date}, administered_by={$administered_by}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required fields missing for medical history update (ID, vaccine_name).", "error");
        }
        header("Location: admin_dashboard.php#pet_medical_history");
        exit;
    }

    // Delete Pet Medical History
    elseif ($action == 'delete_pet_medical_history') {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM pet_medical_history WHERE record_id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                set_feedback("Medical history deleted successfully.");
            } else {
                set_feedback("Error deleting medical history: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#pet_medical_history");
        exit;
    }

    // Update Volunteer Application
    elseif ($action == 'update_volunteer_application') {
        if (!empty($_POST['application_id']) && !empty($_POST['status'])) {
            $application_id = (int)$_POST['application_id'];
            $status = $_POST['status'];

            $stmt = $conn->prepare("UPDATE volunteer_applications SET status = ?, updated_at = NOW() WHERE application_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_volunteer_application: " . $conn->error);
                set_feedback("Error preparing volunteer application update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("si", $status, $application_id)) {
                    error_log("Binding parameters failed for update_volunteer_application: " . $stmt->error);
                    set_feedback("Error binding parameters for volunteer application update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Volunteer application updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("Volunteer application data submitted, but no changes were made. (Possible reason: Application not found with ID {$application_id} or status was the same).", "warning");
                            error_log("Volunteer application update for ID {$application_id} resulted in 0 affected rows. Data: status={$status}");
                        }
                    } else {
                        set_feedback("Error updating volunteer application: " . $stmt->error, "error");
                        error_log("Volunteer application update failed for ID {$application_id}: " . $stmt->error . ". Data: status={$status}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required fields missing for volunteer application update (ID, status).", "error");
        }
        header("Location: admin_dashboard.php#volunteer_applications");
        exit;
    }

    // Delete Volunteer Application
    elseif ($action == 'delete_volunteer_application') {
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM volunteer_applications WHERE application_id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                set_feedback("Volunteer application deleted successfully.");
            } else {
                set_feedback("Error deleting volunteer application: " . $stmt->error, "error");
            }
            $stmt->close();
        }
        header("Location: admin_dashboard.php#volunteer_applications");
        exit;
    }

    // Update Contact Message Status
    elseif ($action == 'update_contact_message') {
        if (!empty($_POST['message_id']) && !empty($_POST['status'])) {
            $message_id = (int)$_POST['message_id'];
            $status = $_POST['status'];

            $stmt = $conn->prepare("UPDATE contact_messages SET status = ? WHERE message_id = ?");
            if (!$stmt) {
                error_log("Prepare failed for update_contact_message: " . $conn->error);
                set_feedback("Error preparing contact message update: " . $conn->error, "error");
            } else {
                if (!$stmt->bind_param("si", $status, $message_id)) {
                    error_log("Binding parameters failed for update_contact_message: " . $stmt->error);
                    set_feedback("Error binding parameters for contact message update: " . $stmt->error, "error");
                } else {
                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            set_feedback("Contact message status updated successfully. Rows affected: " . $stmt->affected_rows);
                        } else {
                            set_feedback("Contact message status submitted, but no changes were made. (Possible reason: Message not found with ID {$message_id} or status was the same).", "warning");
                            error_log("Contact message update for ID {$message_id} resulted in 0 affected rows. Data: status={$status}");
                        }
                    } else {
                        set_feedback("Error updating contact message: " . $stmt->error, "error");
                        error_log("Contact message update failed for ID {$message_id}: " . $stmt->error . ". Data: status={$status}");
                    }
                }
                $stmt->close();
            }
        } else {
            set_feedback("Required fields missing for contact message update (ID, status).", "error");
        }
        header("Location: admin_dashboard.php#contact_messages");
        exit;
    }
}

// Fetch all data
$admins_data = fetch_admins($conn);
$pets_data = fetch_pets($conn);
$users_data = fetch_users($conn);
$adoption_applications_data = fetch_adoption_applications($conn);
$contact_messages_data = fetch_contact_messages($conn);
$pet_behavioral_notes_data = fetch_pet_behavioral_notes($conn);
$pet_foster_reviews_data = fetch_pet_foster_reviews($conn);
$pet_health_info_data = fetch_pet_health_info($conn);
$pet_medical_history_data = fetch_pet_medical_history($conn);
$volunteer_applications_data = fetch_volunteer_applications($conn);
$volunteer_roles_data = fetch_volunteer_roles($conn);

include 'templates/header.php';
?>
<link rel="stylesheet" as="style" onload="this.rel='stylesheet'" href="https://fonts.googleapis.com/css2?display=swap&family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&family=Plus+Jakarta+Sans%3Awght%40400%3B500%3B700%3B800">
<link rel="stylesheet" href="css/header.css">
<link rel="stylesheet" href="css/footer.css">
<link rel="stylesheet" href="css/admin_dashboard.css">

<div class="dashboard-container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Admin Menu</h3>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#admins" class="active">Admins</a></li>
                <li><a href="#users">Users</a></li>
                <li><a href="#adoption_applications">Adoption Applications</a></li>
                <li><a href="#volunteer_applications">Volunteer Applications</a></li>
                <li><a href="#volunteer_roles">Volunteer Roles</a></li>
                <li><a href="#pets">Pets</a></li>
                <li><a href="#pet_behavioral_notes">Pet Behavioral Notes</a></li>
                <li><a href="#pet_foster_reviews">Pet Foster Reviews</a></li>
                <li><a href="#pet_health_info">Pet Health Info</a></li>
                <li><a href="#pet_medical_history">Pet Medical History</a></li>
                <li><a href="#contact_messages">Contact Messages</a></li>
            </ul>
        </nav>
    </aside>

    <main class="content">
        <?php display_feedback(); ?>

        <!-- Admins Section -->
        <section id="admins">
            <h2>Admins Management</h2>
            <div class="crud-buttons">
                <button class="btn-add" onclick="toggleForm('addAdminForm')">Add Admin</button>
            </div>
            <div id="addAdminForm" class="add-form" style="display:none;">
                <h3>Add New Admin</h3>
                <form action="admin_dashboard.php#admins" method="POST">
                    <input type="hidden" name="action" value="add_admin">
                    <label for="admin_username">Username:</label>
                    <input type="text" name="username" id="admin_username" required>
                    <label for="admin_password">Password:</label>
                    <input type="password" name="password_hash" id="admin_password" required>
                    <label for="admin_email">Email:</label>
                    <input type="email" name="email" id="admin_email" required>
                    <label for="admin_full_name">Full Name:</label>
                    <input type="text" name="full_name" id="admin_full_name">
                    <button type="submit" class="btn-add">Save Admin</button>
                </form>
            </div>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($admins_data as $admin): ?>
                        <tr data-id="<?php echo html_escape($admin['admin_id']); ?>">
                            <td><?php echo html_escape($admin['admin_id']); ?></td>
                            <td data-editable="true" data-field="username"><?php echo html_escape($admin['username']); ?></td>
                            <td data-editable="true" data-field="email"><?php echo html_escape($admin['email']); ?></td>
                            <td data-editable="true" data-field="full_name"><?php echo html_escape($admin['full_name'] ?? ''); ?></td>
                            <td>
                                <form action="admin_dashboard.php#admins" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_admin">
                                    <input type="hidden" name="admin_id" value="<?php echo html_escape($admin['admin_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this admin?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($admins_data)): ?><tr><td colspan="5">No admins found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Pets Section -->
        <section id="pets">
            <h2>Pets Management</h2>
            <div class="crud-buttons">
                <button class="btn-add" onclick="toggleForm('addPetForm')">Add Pet</button>
            </div>
            <div id="addPetForm" class="add-form" style="display:none;">
                <h3>Add New Pet</h3>
                <form action="admin_dashboard.php#pets" method="POST">
                    <input type="hidden" name="action" value="add_pet">
                    <label for="pet_name">Name:</label>
                    <input type="text" name="name" id="pet_name" required>
                    <label for="pet_species">Species:</label>
                    <select name="species" id="pet_species" required>
                        <option value="Dog">Dog</option>
                        <option value="Cat">Cat</option>
                        <option value="Other">Other</option>
                    </select>
                    <label for="pet_breed">Breed:</label>
                    <input type="text" name="breed" id="pet_breed" required>
                    <label for="pet_age">Age (Years):</label>
                    <input type="number" name="age" id="pet_age" min="0">
                    <label for="pet_gender">Gender:</label>
                    <select name="gender" id="pet_gender">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    <label for="pet_size">Size:</label>
                    <select name="size" id="pet_size">
                        <option value="">Select Size</option>
                        <option value="Small">Small</option>
                        <option value="Medium">Medium</option>
                        <option value="Large">Large</option>
                    </select>
                    <label for="pet_description">Description:</label>
                    <textarea name="description" id="text"></textarea>
                    <label for="pet_adoption_status">Adoption Status:</label>
                    <select name="adoption_status" id="pet_adoption_status">
                        <option value="Available">Available</option>
                        <option value="Pending">Pending</option>
                        <option value="Adopted">Adopted</option>
                    </select>
                    <label for="pet_primary_image_url">Image URL:</label>
                    <input type="text" name="primary_image_url" id="pet_primary_image_url">
                    <button type="submit" class="btn-add">Save Pet</button>
                </form>
            </div>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Species</th><th>Breed</th><th>Age</th><th>Gender</th><th>Size</th><th>Description</th><th>Adoption Status</th><th>Image</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($pets_data as $pet): ?>
                        <tr data-id="<?php echo html_escape($pet['pet_id']); ?>">
                            <td><?php echo html_escape($pet['pet_id']); ?></td>
                            <td data-editable="true" data-field="name"><?php echo html_escape($pet['name']); ?></td>
                            <td data-editable="true" data-field="species">
                                <select name="species">
                                    <option value="Dog" <?php echo $pet['species'] == 'Dog' ? 'selected' : ''; ?>>Dog</option>
                                    <option value="Cat" <?php echo $pet['species'] == 'Cat' ? 'selected' : ''; ?>>Cat</option>
                                    <option value="Other" <?php echo $pet['species'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </td>
                            <td data-editable="true" data-field="breed"><?php echo html_escape($pet['breed']); ?></td>
                            <td data-editable="true" data-field="age"><?php echo html_escape($pet['age'] ?? ''); ?></td>
                            <td data-editable="true" data-field="gender">
                                <select name="gender">
                                    <option value="" <?php if (empty($pet['gender'])) echo 'selected'; ?>>Select</option>
                                    <option value="Male" <?php echo $pet['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $pet['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                </select>
                            </td>
                            <td data-editable="true" data-field="size">
                                <select name="size">
                                    <option value="" <?php if (empty($pet['size'])) echo 'selected'; ?>>Select</option>
                                    <option value="Small" <?php echo $pet['size'] == 'Small' ? 'selected' : ''; ?>>Small</option>
                                    <option value="Medium" <?php echo $pet['size'] == 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                    <option value="Large" <?php echo $pet['size'] == 'Large' ? 'selected' : ''; ?>>Large</option>
                                </select>
                            </td>
                            <td data-editable="true" data-field="description"><?php echo html_escape($pet['description'] ?? ''); ?></td>
                            <td data-editable="true" data-field="adoption_status">
                                <select name="adoption_status">
                                    <option value="Available" <?php echo $pet['adoption_status'] == 'Available' ? 'selected' : ''; ?>>Available</option>
                                    <option value="Pending" <?php echo $pet['adoption_status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Adopted" <?php echo $pet['adoption_status'] == 'Adopted' ? 'selected' : ''; ?>>Adopted</option>
                                </select>
                            </td>
                            <td>
                                <?php if(!empty($pet['primary_image_url'])): ?>
                                    <img src="<?php echo html_escape($pet['primary_image_url']); ?>"
                                         alt="<?php echo html_escape($pet['name']); ?>"
                                         style="width:50px; height:auto; cursor:pointer;"
                                         class="pet-image-clickable"
                                         data-pet-id="<?php echo html_escape($pet['pet_id']); ?>">
                                <?php else: ?>
                                    <div class="pet-image-clickable"
                                         data-pet-id="<?php echo html_escape($pet['pet_id']); ?>"
                                         style="width:50px; height:50px; border:1px dashed #ccc; display:flex; align-items:center; justify-content:center; cursor:pointer;">
                                         Add Img
                                    </div>
                                <?php endif; ?>
                                <input type="text"
                                       name="primary_image_url"
                                       class="pet-image-url-input"
                                       data-pet-id="<?php echo html_escape($pet['pet_id']); ?>"
                                       value="<?php echo html_escape($pet['primary_image_url'] ?? ''); ?>"
                                       style="display:none;">
                            </td>
                            <td>
                                <form action="admin_dashboard.php#pets" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_pet">
                                    <input type="hidden" name="pet_id" value="<?php echo html_escape($pet['pet_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this pet?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pets_data)): ?><tr><td colspan="11">No pets found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Users Section -->
        <section id="users">
            <h2>Users Management</h2>
            <div class="crud-buttons">
                <button class="btn-add" onclick="toggleForm('addUserForm')">Add User</button>
            </div>
            <div id="addUserForm" class="add-form" style="display:none;">
                <h3>Add New User</h3>
                <form action="admin_dashboard.php#users" method="POST">
                    <input type="hidden" name="action" value="add_user">
                    <label for="user_username">Username:</label>
                    <input type="text" name="username" id="user_username" required>
                    <label for="user_password">Password:</label>
                    <input type="password" name="password_hash" id="user_password" required>
                    <label for="user_email">Email:</label>
                    <input type="email" name="email" id="user_email" required>
                    <label for="user_full_name">Full Name:</label>
                    <input type="text" name="full_name" id="user_full_name">
                    <button type="submit" class="btn-add">Save User</button>
                </form>
            </div>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($users_data as $user): ?>
                        <tr data-id="<?php echo html_escape($user['user_id']); ?>">
                            <td><?php echo html_escape($user['user_id']); ?></td>
                            <td data-editable="true" data-field="username"><?php echo html_escape($user['username']); ?></td>
                            <td data-editable="true" data-field="email"><?php echo html_escape($user['email']); ?></td>
                            <td data-editable="true" data-field="full_name"><?php echo html_escape($user['full_name'] ?? ''); ?></td>
                            <td>
                                <form action="admin_dashboard.php#users" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_user">
                                    <input type="hidden" name="user_id" value="<?php echo html_escape($user['user_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users_data)): ?><tr><td colspan="5">No users found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Adoption Applications Section -->
        <section id="adoption_applications">
            <h2>Adoption Applications Management</h2>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>ID</th><th>User ID</th><th>Animal ID</th><th>Applicant Name</th><th>Status</th><th>Application Date</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($adoption_applications_data as $app): ?>
                        <tr data-id="<?php echo html_escape($app['application_id']); ?>">
                            <td><?php echo html_escape($app['application_id']); ?></td>
                            <td><?php echo html_escape($app['user_id']); ?></td>
                            <td><?php echo html_escape($app['animal_id']); ?></td>
                            <td><?php echo html_escape($app['applicant_name']); ?></td>
                            <td data-editable="true" data-field="status">
                                <select name="status">
                                    <option value="Pending" <?php echo $app['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Approved" <?php echo $app['status'] == 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="Rejected" <?php echo $app['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </td>
                            <td><?php echo html_escape($app['application_date']); ?></td>
                            <td>
                                <form action="admin_dashboard.php#adoption_applications" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_adoption_application">
                                    <input type="hidden" name="id" value="<?php echo html_escape($app['application_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this application?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($adoption_applications_data)): ?><tr><td colspan="7">No adoption applications found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Contact Messages Section -->
        <section id="contact_messages">
            <h2>Contact Messages</h2>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Submission Date</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($contact_messages_data as $msg): ?>
                        <tr data-id="<?php echo html_escape($msg['message_id']); ?>">
                            <td><?php echo html_escape($msg['message_id']); ?></td>
                            <td><?php echo html_escape($msg['name']); ?></td>
                            <td><?php echo html_escape($msg['email']); ?></td>
                            <td><?php echo html_escape($msg['subject']); ?></td>
                            <td><?php echo nl2br(html_escape($msg['message_text'])); ?></td>
                            <td><?php echo html_escape($msg['submission_date']); ?></td>
                            <td data-editable="true" data-field="status">
                                <select name="status">
                                    <option value="New" <?php echo $msg['status'] == 'New' ? 'selected' : ''; ?>>New</option>
                                    <option value="Read" <?php echo $msg['status'] == 'Read' ? 'selected' : ''; ?>>Read</option>
                                    <option value="Replied" <?php echo $msg['status'] == 'Replied' ? 'selected' : ''; ?>>Replied</option>
                                    <option value="Closed" <?php echo $msg['status'] == 'Closed' ? 'selected' : ''; ?>>Closed</option>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($contact_messages_data)): ?><tr><td colspan="7">No contact messages found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Pet Behavioral Notes Section -->
        <section id="pet_behavioral_notes">
            <h2>Pet Behavioral Notes</h2>
            <div class="crud-buttons">
                <button class="btn-add" onclick="toggleForm('addBehavioralNoteForm')">Add Note</button>
            </div>
            <div id="addBehavioralNoteForm" class="add-form" style="display:none;">
                <h3>Add New Behavioral Note</h3>
                <form action="admin_dashboard.php#pet_behavioral_notes" method="POST">
                    <input type="hidden" name="action" value="add_pet_behavioral_note">
                    <label for="note_pet_id">Pet ID:</label>
                    <input type="number" name="pet_id" id="note_pet_id" required>
                    <label for="note_text">Note:</label>
                    <textarea name="note" id="note_text" required></textarea>
                    <label for="note_recorded_date">Recorded Date:</label>
                    <input type="date" name="recorded_date" id="note_recorded_date">
                    <label for="note_recorded_by">Recorded By:</label>
                    <input type="text" name="recorded_by" id="note_recorded_by">
                    <button type="submit" class="btn-add">Save Note</button>
                </form>
            </div>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>Note ID</th><th>Pet ID</th><th>Note</th><th>Recorded Date</th><th>Recorded By</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($pet_behavioral_notes_data as $note): ?>
                        <tr data-id="<?php echo html_escape($note['note_id']); ?>">
                            <td><?php echo html_escape($note['note_id']); ?></td>
                            <td><?php echo html_escape($note['pet_id']); ?></td>
                            <td data-editable="true" data-field="note"><?php echo nl2br(html_escape(substr($note['note'], 0, 150) . (strlen($note['note']) > 150 ? '...' : ''))); ?></td>
                            <td data-editable="true" data-field="recorded_date"><?php echo html_escape($note['recorded_date']); ?></td>
                            <td data-editable="true" data-field="recorded_by"><?php echo html_escape($note['recorded_by']); ?></td>
                            <td>
                                <form action="admin_dashboard.php#pet_behavioral_notes" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_pet_behavioral_note">
                                    <input type="hidden" name="id" value="<?php echo html_escape($note['note_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this note?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pet_behavioral_notes_data)): ?><tr><td colspan="6">No behavioral notes found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Pet Foster Reviews Section -->
        <section id="pet_foster_reviews">
            <h2>Pet Foster Reviews</h2>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>Review ID</th><th>Pet ID</th><th>Review</th><th>Review Date</th><th>Reviewer Name</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($pet_foster_reviews_data as $review): ?>
                        <tr data-id="<?php echo html_escape($review['review_id']); ?>">
                            <td><?php echo html_escape($review['review_id']); ?></td>
                            <td><?php echo html_escape($review['pet_id']); ?></td>
                            <td data-editable="true" data-field="review"><?php echo nl2br(html_escape(substr($review['review'], 0, 100) . (strlen($review['review']) > 100 ? '...' : ''))); ?></td>
                            <td data-editable="true" data-field="review_date"><?php echo html_escape($review['review_date']); ?></td>
                            <td data-editable="true" data-field="reviewer_name"><?php echo html_escape($review['reviewer_name']); ?></td>
                            <td>
                                <form action="admin_dashboard.php#pet_foster_reviews" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_pet_foster_review">
                                    <input type="hidden" name="id" value="<?php echo html_escape($review['review_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this review?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pet_foster_reviews_data)): ?><tr><td colspan="6">No foster reviews found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Pet Health Info Section -->
        <section id="pet_health_info">
            <h2>Pet Health Info</h2>
            <div class="crud-buttons">
                <button class="btn-add" onclick="toggleForm('addHealthInfoForm')">Add Health Info</button>
            </div>
            <div id="addHealthInfoForm" class="add-form" style="display:none;">
                <h3>Add New Health Info</h3>
                <form action="admin_dashboard.php#pet_health_info" method="POST">
                    <input type="hidden" name="action" value="add_pet_health_info">
                    <label for="health_pet_id">Pet ID:</label>
                    <input type="number" name="pet_id" id="health_pet_id" required>
                    <label for="allergy_info">Allergy Info:</label>
                    <textarea name="allergy_info" id="allergy_info"></textarea>
                    <label for="medication_info">Medication Info:</label>
                    <textarea name="medication_info" id="medication_info"></textarea>
                    <button type="submit" class="btn-add">Save Health Info</button>
                </form>
            </div>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>Info ID</th><th>Pet ID</th><th>Allergy Info</th><th>Medication Info</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($pet_health_info_data as $health): ?>
                        <tr data-id="<?php echo html_escape($health['info_id']); ?>">
                            <td><?php echo html_escape($health['info_id']); ?></td>
                            <td><?php echo html_escape($health['pet_id']); ?></td>
                            <td data-editable="true" data-field="allergy_info"><?php echo html_escape($health['allergy_info'] ?? ''); ?></td>
                            <td data-editable="true" data-field="medication_info"><?php echo html_escape($health['medication_info'] ?? ''); ?></td>
                            <td>
                                <form action="admin_dashboard.php#pet_health_info" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_pet_health_info">
                                    <input type="hidden" name="id" value="<?php echo html_escape($health['info_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this health info?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pet_health_info_data)): ?><tr><td colspan="5">No health info found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Pet Medical History Section -->
        <section id="pet_medical_history">
            <h2>Pet Medical History</h2>
            <div class="crud-buttons">
                <button class="btn-add" onclick="toggleForm('addMedicalHistoryForm')">Add Medical Record</button>
            </div>
            <div id="addMedicalHistoryForm" class="add-form" style="display:none;">
                <h3>Add New Medical Record</h3>
                <form action="admin_dashboard.php#pet_medical_history" method="POST">
                    <input type="hidden" name="action" value="add_pet_medical_history">
                    <label for="medical_pet_id">Pet ID:</label>
                    <input type="number" name="pet_id" id="medical_pet_id" required>
                    <label for="vaccine_name">Vaccine Name:</label>
                    <input type="text" name="vaccine_name" id="vaccine_name" required>
                    <label for="administration_date">Administration Date:</label>
                    <input type="date" name="administration_date" id="administration_date">
                    <label for="administered_by">Administered By:</label>
                    <input type="text" name="administered_by" id="administered_by">
                    <button type="submit" class="btn-add">Save Record</button>
                </form>
            </div>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>Record ID</th><th>Pet ID</th><th>Vaccine Name</th><th>Administration Date</th><th>Administered By</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($pet_medical_history_data as $history): ?>
                        <tr data-id="<?php echo html_escape($history['record_id']); ?>">
                            <td><?php echo html_escape($history['record_id']); ?></td>
                            <td><?php echo html_escape($history['pet_id']); ?></td>
                            <td data-editable="true" data-field="vaccine_name"><?php echo html_escape($history['vaccine_name']); ?></td>
                            <td data-editable="true" data-field="administration_date"><?php echo html_escape($history['administration_date']); ?></td>
                            <td data-editable="true" data-field="administered_by"><?php echo html_escape($history['administered_by'] ?? ''); ?></td>
                            <td>
                                <form action="admin_dashboard.php#pet_medical_history" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_pet_medical_history">
                                    <input type="hidden" name="id" value="<?php echo html_escape($history['record_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this record?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pet_medical_history_data)): ?><tr><td colspan="6">No medical history found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Volunteer Applications Section -->
        <section id="volunteer_applications">
            <h2>Volunteer Applications</h2>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>App ID</th><th>User ID</th><th>Role ID</th><th>Applicant Name</th><th>Status</th><th>Application Date</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($volunteer_applications_data as $vol_app): ?>
                        <tr data-id="<?php echo html_escape($vol_app['application_id']); ?>">
                            <td><?php echo html_escape($vol_app['application_id']); ?></td>
                            <td><?php echo html_escape($vol_app['user_id']); ?></td>
                            <td><?php echo html_escape($vol_app['role_id']); ?></td>
                            <td><?php echo html_escape($vol_app['applicant_name']); ?></td>
                            <td data-editable="true" data-field="status">
                                <select name="status">
                                    <option value="Pending" <?php echo $vol_app['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Approved" <?php echo $vol_app['status'] == 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="Rejected" <?php echo $vol_app['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </td>
                            <td><?php echo html_escape($vol_app['application_date']); ?></td>
                            <td>
                                <form action="admin_dashboard.php#volunteer_applications" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_volunteer_application">
                                    <input type="hidden" name="id" value="<?php echo html_escape($vol_app['application_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this application?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($volunteer_applications_data)): ?><tr><td colspan="7">No volunteer applications found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Volunteer Roles Section -->
        <section id="volunteer_roles">
            <h2>Volunteer Roles</h2>
            <div class="crud-buttons">
                <button class="btn-add" onclick="toggleForm('addRoleForm')">Add Role</button>
            </div>
            <div id="addRoleForm" class="add-form" style="display:none;">
                <h3>Add New Volunteer Role</h3>
                <form action="admin_dashboard.php#volunteer_roles" method="POST">
                    <input type="hidden" name="action" value="add_volunteer_role">
                    <label for="role_name">Role Name:</label>
                    <input type="text" name="role_name" id="role_name" required>
                    <label for="role_description">Description:</label>
                    <textarea name="description" id="role_description"></textarea>
                    <button type="submit" class="btn-add">Save Role</button>
                </form>
            </div>
            <div class="table-responsive-wrapper">
                <table>
                    <thead><tr><th>ID</th><th>Role Name</th><th>Description</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($volunteer_roles_data as $role): ?>
                        <tr data-id="<?php echo html_escape($role['role_id']); ?>">
                            <td><?php echo html_escape($role['role_id']); ?></td>
                            <td data-editable="true" data-field="role_name"><?php echo html_escape($role['role_name']); ?></td>
                            <td data-editable="true" data-field="description"><?php echo nl2br(html_escape($role['description'] ?? '')); ?></td>
                            <td>
                                <form action="admin_dashboard.php#volunteer_roles" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete_volunteer_role">
                                    <input type="hidden" name="id" value="<?php echo html_escape($role['role_id']); ?>">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this role?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($volunteer_roles_data)): ?><tr><td colspan="4">No volunteer roles found.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<!-- Modal for View Details -->
<div id="viewModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
    <div style="background:#fff; margin:10% auto; padding:20px; width:80%; max-width:600px; border-radius:8px;">
        <h3>Details</h3>
        <div id="modalContent"></div>
        <button onclick="closeModal()" class="btn-add">Close</button>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:1050; justify-content:center; align-items:center;">
    <div style="background:#fff; padding:25px; border-radius:8px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); width:90%; max-width:450px; text-align:center;">
        <h3 id="confirmModalTitle" style="margin-top:0; margin-bottom:15px; font-size:1.4em;">Confirm Action</h3>
        <p id="confirmModalMessage" style="margin-bottom:25px; font-size:1.1em;">Are you sure you want to proceed?</p>
        <div class="confirm-modal-actions">
            <button id="confirmModalCancelBtn" class="btn-secondary" style="margin-right:10px;">Cancel</button>
            <button id="confirmModalConfirmBtn" class="btn-danger">Confirm</button>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:1050; justify-content:center; align-items:center;">
    <div style="background:#fff; padding:25px; border-radius:8px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); width:90%; max-width:450px; text-align:center;">
        <h3 id="confirmModalTitle" style="margin-top:0; margin-bottom:15px; font-size:1.4em;">Confirm Action</h3>
        <p id="confirmModalMessage" style="margin-bottom:25px; font-size:1.1em;">Are you sure you want to proceed?</p>
        <div class="confirm-modal-actions">
            <button id="confirmModalCancelBtn" class="btn-secondary" style="margin-right:10px;">Cancel</button>
            <button id="confirmModalConfirmBtn" class="btn-danger">Confirm</button>
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div id="toastNotificationContainer" style="position:fixed; top:80px; right:20px; z-index:2000; display:flex; flex-direction:column; gap:10px;">
    <!-- Toasts will be appended here by JS -->
</div>

<script src="js/admin_dashboard.js"></script>
<?php
// $conn->close(); // Removed, $conn is managed by includes/database.php or globally
include 'templates/footer.php';
?>