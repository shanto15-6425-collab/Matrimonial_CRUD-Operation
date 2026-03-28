<?php
require 'config.php';

$stmt = $pdo->query("SELECT * FROM matrimonial_biodata ORDER BY id DESC");
$biodatas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Matrimonial Biodata - Modern</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Matrimonial Biodata</h1>
            <p>Find your perfect match</p>
            <a href="add.php" class="btn btn-primary">+ Add New Biodata</a>
        </header>

        <?php if (count($biodatas) > 0): ?>
            <div class="cards-grid">
                <?php foreach ($biodatas as $b): ?>
                    <div class="card">
                        <div class="card-photo">
                            <?php if ($b['photo_path'] && file_exists($b['photo_path'])): ?>
                                <img src="<?= htmlspecialchars($b['photo_path']) ?>" alt="Photo">
                            <?php else: ?>
                                <img src="uploads/default.png" alt="Default photo">
                            <?php endif; ?>
                        </div>
                        <div class="card-info">
                            <h3><?= htmlspecialchars($b['full_name']) ?></h3>
                            <p><strong>Age:</strong> <?= date_diff(date_create($b['birth_date']), date_create('today'))->y ?> years</p>
                            <p><strong>Height:</strong> <?= htmlspecialchars($b['height']) ?></p>
                            <p><strong>Religion:</strong> <?= htmlspecialchars($b['religion']) ?></p>
                            <p><strong>Occupation:</strong> <?= htmlspecialchars($b['occupation']) ?></p>
                            <p><strong>Contact:</strong> <?= htmlspecialchars($b['contact']) ?></p>
                        </div>
                        <div class="card-actions">
                            <a href="edit.php?id=<?= $b['id'] ?>" class="btn btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this biodata?')">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>No biodata found. <a href="add.php">Create your first biodata</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>