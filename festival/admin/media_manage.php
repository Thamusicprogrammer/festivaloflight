<?php
// admin/media_manage.php
require_once "../includes/db.php"; // DB connection
session_start();

// OPTIONAL: check if admin is logged in
// if (!isset($_SESSION['admin_logged_in'])) {
//     header("Location: login.php");
//     exit();
// }

$msg = "";

// Handle file upload
if (isset($_POST['upload'])) {
    $title = trim($_POST['title']);
    $caption = trim($_POST['caption']);
    $file = $_FILES['media'];

    if (!empty($title) && $file['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($file['name']);
        $targetFile = $targetDir . $fileName;

        // Allowed file types
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'webm'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                // Save to DB
                $stmt = $conn->prepare("INSERT INTO homepage_media (title, caption, file_path, file_type) VALUES (?, ?, ?, ?)");
                $type = (in_array($ext, ['mp4', 'webm'])) ? 'video' : 'image';
                $stmt->bind_param("ssss", $title, $caption, $fileName, $type);
                if ($stmt->execute()) {
                    $msg = "✅ Media uploaded successfully!";
                } else {
                    $msg = "❌ Database error: " . $conn->error;
                }
            } else {
                $msg = "❌ Error moving uploaded file.";
            }
        } else {
            $msg = "❌ Invalid file type.";
        }
    } else {
        $msg = "❌ Please provide a title and select a file.";
    }
}

// Delete media
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = $conn->query("SELECT file_path FROM homepage_media WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        @unlink("../uploads/" . $row['file_path']);
    }
    $conn->query("DELETE FROM homepage_media WHERE id = $id");
    header("Location: media_manage.php");
    exit();
}

// Fetch existing media
$media = $conn->query("SELECT * FROM homepage_media ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Homepage Media</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .msg { margin-bottom: 10px; }
        .media-grid { display: flex; flex-wrap: wrap; gap: 15px; }
        .media-item { border: 1px solid #ccc; padding: 10px; width: 250px; text-align: center; }
        .media-item img, .media-item video { max-width: 100%; height: auto; }
    </style>
</head>
<body>

<h2>Manage Homepage Carousel</h2>
<p class="msg"><?= $msg ?></p>

<form action="" method="post" enctype="multipart/form-data">
    <p>
        <label>Title:</label><br>
        <input type="text" name="title" required>
    </p>
    <p>
        <label>Caption:</label><br>
        <textarea name="caption" rows="3"></textarea>
    </p>
    <p>
        <label>Select Image/Video:</label><br>
        <input type="file" name="media" accept="image/*,video/*" required>
    </p>
    <p>
        <button type="submit" name="upload">Upload</button>
    </p>
</form>

<hr>

<h3>Uploaded Media</h3>
<div class="media-grid">
    <?php while ($row = $media->fetch_assoc()): ?>
        <div class="media-item">
            <strong><?= htmlspecialchars($row['title']) ?></strong>
            <p><?= htmlspecialchars($row['caption']) ?></p>
            <?php if ($row['file_type'] == 'image'): ?>
                <img src="../uploads/<?= $row['file_path'] ?>" alt="">
            <?php else: ?>
                <video controls>
                    <source src="../uploads/<?= $row['file_path'] ?>" type="video/mp4">
                </video>
            <?php endif; ?>
            <br><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this media?')">🗑 Delete</a>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>
