<?php
require 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM matrimonial_biodata WHERE id = ?");
$stmt->execute([$id]);
$biodata = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$biodata) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    $photo_path = $biodata['photo_path'];

    // Handle new photo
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
                if ($biodata['photo_path'] && file_exists($biodata['photo_path'])) {
                    unlink($biodata['photo_path']);
                }
                $photo_path = $target;
            } else {
                $error = "Failed to upload photo.";
            }
        }
    }

    if (empty($error)) {
        $sql = "UPDATE matrimonial_biodata SET
                full_name = ?, birth_date = ?, birth_time = ?, birth_place = ?, religion = ?, caste = ?,
                height = ?, blood_group = ?, education = ?, occupation = ?, father_name = ?,
                father_occupation = ?, mother_name = ?, sisters = ?, brothers = ?, contact = ?,
                address = ?, photo_path = ?
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $full_name, $birth_date, $birth_time, $birth_place, $religion, $caste,
            $height, $blood_group, $education, $occupation, $father_name,
            $father_occupation, $mother_name, $sisters, $brothers, $contact,
            $address, $photo_path, $id
        ]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Matrimonial Biodata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form-container">
        <header>
            <h1>Edit Biodata</h1>
            <a href="index.php" class="btn btn-secondary">← Back to List</a>
        </header>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form id="biodataForm" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-column">
                    <h2>Personal Information</h2>
                    <div class="form-group">
                        <label for="fullName">Full Name *</label>
                        <input type="text" id="fullName" name="fullName" value="<?= htmlspecialchars($biodata['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="birthDate">Birth Date *</label>
                        <input type="date" id="birthDate" name="birthDate" value="<?= htmlspecialchars($biodata['birth_date']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="birthTime">Birth Time *</label>
                        <input type="time" id="birthTime" name="birthTime" value="<?= htmlspecialchars($biodata['birth_time']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="birthPlace">Birth Place *</label>
                        <input type="text" id="birthPlace" name="birthPlace" value="<?= htmlspecialchars($biodata['birth_place']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="religion">Religion *</label>
                        <input type="text" id="religion" name="religion" value="<?= htmlspecialchars($biodata['religion']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="caste">Caste *</label>
                        <input type="text" id="caste" name="caste" value="<?= htmlspecialchars($biodata['caste']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="height">Height (e.g., 5 ft 6 in) *</label>
                        <input type="text" id="height" name="height" value="<?= htmlspecialchars($biodata['height']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="bloodGroup">Blood Group *</label>
                        <select id="bloodGroup" name="bloodGroup" required>
                            <option value="">Select</option>
                            <?php
                            $groups = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
                            foreach ($groups as $bg):
                                $selected = ($bg == $biodata['blood_group']) ? 'selected' : '';
                                echo "<option value='$bg' $selected>$bg</option>";
                            endforeach;
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="education">Education *</label>
                        <input type="text" id="education" name="education" value="<?= htmlspecialchars($biodata['education']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="occupation">Occupation *</label>
                        <input type="text" id="occupation" name="occupation" value="<?= htmlspecialchars($biodata['occupation']) ?>" required>
                    </div>
                </div>

                <div class="form-column">
                    <h2>Family Information</h2>
                    <div class="form-group">
                        <label for="fatherName">Father's Name *</label>
                        <input type="text" id="fatherName" name="fatherName" value="<?= htmlspecialchars($biodata['father_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="fatherOccupation">Father's Occupation *</label>
                        <input type="text" id="fatherOccupation" name="fatherOccupation" value="<?= htmlspecialchars($biodata['father_occupation']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="motherName">Mother's Name *</label>
                        <input type="text" id="motherName" name="motherName" value="<?= htmlspecialchars($biodata['mother_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="sisters">Sisters (e.g., 1 (0 Married)) *</label>
                        <input type="text" id="sisters" name="sisters" value="<?= htmlspecialchars($biodata['sisters']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="brothers">Brothers (e.g., 2 (1 Married)) *</label>
                        <input type="text" id="brothers" name="brothers" value="<?= htmlspecialchars($biodata['brothers']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="contact">Contact No. *</label>
                        <input type="tel" id="contact" name="contact" value="<?= htmlspecialchars($biodata['contact']) ?>" required pattern="^(?:\+?88)?01[3-9]\d{8}$">
                    </div>
                    <div class="form-group">
                        <label for="address">Address *</label>
                        <textarea id="address" name="address" rows="3" required><?= htmlspecialchars($biodata['address']) ?></textarea>
                    </div>

                    <div class="form-group photo-upload">
                        <label>Profile Photo</label>
                        <div class="photo-preview-container">
                            <img id="preview" src="<?= $biodata['photo_path'] ? htmlspecialchars($biodata['photo_path']) : 'uploads/default.png' ?>" alt="Preview" class="photo-preview">
                        </div>
                        <input type="file" id="photoUpload" name="photoUpload" accept="image/*">
                        <small>Leave empty to keep current photo</small>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Biodata</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>