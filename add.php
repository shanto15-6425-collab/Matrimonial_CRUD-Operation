<?php
require 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize inputs (same as before)
    $full_name          = trim($_POST['fullName']);
    $birth_date         = $_POST['birthDate'];
    $birth_time         = $_POST['birthTime'];
    $birth_place        = trim($_POST['birthPlace']);
    $religion           = trim($_POST['religion']);
    $caste              = trim($_POST['caste']);
    $height             = trim($_POST['height']);
    $blood_group        = $_POST['bloodGroup'];
    $education          = trim($_POST['education']);
    $occupation         = trim($_POST['occupation']);
    $father_name        = trim($_POST['fatherName']);
    $father_occupation  = trim($_POST['fatherOccupation']);
    $mother_name        = trim($_POST['motherName']);
    $sisters            = trim($_POST['sisters']);
    $brothers           = trim($_POST['brothers']);
    $contact            = trim($_POST['contact']);
    $address            = trim($_POST['address']);

    // Validation
    if (empty($full_name) || empty($birth_date) || empty($contact)) {
        $error = "All fields are required.";
    } else {
        // Handle photo upload
        $photo_path = null;
        if (isset($_FILES['photoUpload']) && $_FILES['photoUpload']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

            $ext = pathinfo($_FILES['photoUpload']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array(strtolower($ext), $allowed)) {
                $error = "Only JPG, PNG, GIF files are allowed.";
            } else {
                $filename = uniqid() . '.' . $ext;
                $target = $upload_dir . $filename;
                if (move_uploaded_file($_FILES['photoUpload']['tmp_name'], $target)) {
                    $photo_path = $target;
                } else {
                    $error = "Failed to upload photo.";
                }
            }
        }

        if (empty($error)) {
            $sql = "INSERT INTO matrimonial_biodata 
                    (full_name, birth_date, birth_time, birth_place, religion, caste, height, blood_group,
                     education, occupation, father_name, father_occupation, mother_name, sisters, brothers,
                     contact, address, photo_path)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $full_name, $birth_date, $birth_time, $birth_place, $religion, $caste, $height, $blood_group,
                $education, $occupation, $father_name, $father_occupation, $mother_name, $sisters, $brothers,
                $contact, $address, $photo_path
            ]);
            header("Location: index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Matrimonial Biodata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form-container">
        <header>
            <h1>Create Biodata</h1>
            <a href="index.php" class="btn btn-secondary">← Back to List</a>
        </header>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form id="biodataForm" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <!-- Left column: Personal details -->
                <div class="form-column">
                    <h2>Personal Information</h2>
                    <div class="form-group">
                        <label for="fullName">Full Name *</label>
                        <input type="text" id="fullName" name="fullName" required>
                    </div>
                    <div class="form-group">
                        <label for="birthDate">Birth Date *</label>
                        <input type="date" id="birthDate" name="birthDate" required>
                    </div>
                    <div class="form-group">
                        <label for="birthTime">Birth Time *</label>
                        <input type="time" id="birthTime" name="birthTime" required>
                    </div>
                    <div class="form-group">
                        <label for="birthPlace">Birth Place *</label>
                        <input type="text" id="birthPlace" name="birthPlace" required>
                    </div>
                    <div class="form-group">
                        <label for="religion">Religion *</label>
                        <input type="text" id="religion" name="religion" required>
                    </div>
                    <div class="form-group">
                        <label for="caste">Caste *</label>
                        <input type="text" id="caste" name="caste" required>
                    </div>
                    <div class="form-group">
                        <label for="height">Height (e.g., 5 ft 6 in) *</label>
                        <input type="text" id="height" name="height" required>
                    </div>
                    <div class="form-group">
                        <label for="bloodGroup">Blood Group *</label>
                        <select id="bloodGroup" name="bloodGroup" required>
                            <option value="">Select</option>
                            <option value="A+">A+</option><option value="A-">A-</option>
                            <option value="B+">B+</option><option value="B-">B-</option>
                            <option value="O+">O+</option><option value="O-">O-</option>
                            <option value="AB+">AB+</option><option value="AB-">AB-</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="education">Education *</label>
                        <input type="text" id="education" name="education" required>
                    </div>
                    <div class="form-group">
                        <label for="occupation">Occupation *</label>
                        <input type="text" id="occupation" name="occupation" required>
                    </div>
                </div>

                <!-- Right column: Family & photo -->
                <div class="form-column">
                    <h2>Family Information</h2>
                    <div class="form-group">
                        <label for="fatherName">Father's Name *</label>
                        <input type="text" id="fatherName" name="fatherName" required>
                    </div>
                    <div class="form-group">
                        <label for="fatherOccupation">Father's Occupation *</label>
                        <input type="text" id="fatherOccupation" name="fatherOccupation" required>
                    </div>
                    <div class="form-group">
                        <label for="motherName">Mother's Name *</label>
                        <input type="text" id="motherName" name="motherName" required>
                    </div>
                    <div class="form-group">
                        <label for="sisters">Sisters (e.g., 1 (0 Married)) *</label>
                        <input type="text" id="sisters" name="sisters" required>
                    </div>
                    <div class="form-group">
                        <label for="brothers">Brothers (e.g., 2 (1 Married)) *</label>
                        <input type="text" id="brothers" name="brothers" required>
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact No. *</label>
                        <input type="tel" id="contact" name="contact" required pattern="^(?:\+?88)?01[3-9]\d{8}$">
                    </div>
                    <div class="form-group">
                        <label for="address">Address *</label>
                        <textarea id="address" name="address" rows="3" required></textarea>
                    </div>

                    <div class="form-group photo-upload">
                        <label>Profile Photo</label>
                        <div class="photo-preview-container">
                            <img id="preview" src="uploads/default.png" alt="Preview" class="photo-preview">
                        </div>
                        <input type="file" id="photoUpload" name="photoUpload" accept="image/*">
                        <small>Leave empty to use default</small>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Biodata</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>