<?php
// Include database connection
require_once "db_connect.php";

$gemTitle = "";
$governorate = "";
$category = "";
$mapsLink = "";
$gemDesc = "";
$imagePath = "images/default-gem.jpg";
$insertSuccess = false;
$errorMessage = "";
$insertedId = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $gemTitle = trim($_POST["gem_title"] ?? "");
    $governorate = trim($_POST["governorate"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $mapsLink = trim($_POST["maps_link"] ?? "");
    $gemDesc = trim($_POST["gem_desc"] ?? "");

    // Basic server-side check for required fields
    if ($gemTitle === "" || $governorate === "" || $category === "" || $gemDesc === "") {
        $errorMessage = "Please fill in all required fields (Gem Name, Governorate, Category, and Description).";
    } else {
        // Handle optional image upload if provided
        if (isset($_FILES["gem_image"]) && $_FILES["gem_image"]["error"] === UPLOAD_ERR_OK) {
            $uploadDir = "images/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $originalName = basename($_FILES["gem_image"]["name"]);
            $safeName = time() . "_" . preg_replace("/[^A-Za-z0-9._-]/", "_", $originalName);
            $targetFile = $uploadDir . $safeName;

            if (move_uploaded_file($_FILES["gem_image"]["tmp_name"], $targetFile)) {
                $imagePath = $targetFile;
            }
        }

        // Insert new record into hidden_gems table using prepared statement
        $sql = "INSERT INTO hidden_gems (gem_title, governorate, category, maps_link, gem_desc, image_path) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ssssss", $gemTitle, $governorate, $category, $mapsLink, $gemDesc, $imagePath);
            if ($stmt->execute()) {
                $insertSuccess = true;
                $insertedId = $stmt->insert_id;
            } else {
                $errorMessage = "Failed to insert gem into database: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $errorMessage = "Database statement preparation failed: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gem Submission Result - Oman Treasures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.html">Oman Treasures</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link" href="add-gem.html">Add Gem</a>
                <a class="nav-link" href="search_gems.php">Search Gems</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white fw-semibold py-3">
                Hidden Gem Submission &amp; Database Insert Result
            </div>
            <div class="card-body p-4">
                <?php if ($insertSuccess): ?>
                    <div class="alert alert-success">
                        New hidden gem <strong><?php echo htmlspecialchars($gemTitle); ?></strong> has been saved to the database (ID: <strong><?php echo (int)$insertedId; ?></strong>).
                    </div>
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Field</th>
                                <th>Saved Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Gem ID</td><td><?php echo (int)$insertedId; ?></td></tr>
                            <tr><td>Gem / Landmark Name</td><td><?php echo htmlspecialchars($gemTitle); ?></td></tr>
                            <tr><td>Governorate</td><td><?php echo htmlspecialchars($governorate); ?></td></tr>
                            <tr><td>Category</td><td><?php echo htmlspecialchars($category); ?></td></tr>
                            <tr><td>Maps Link / Coordinates</td><td><?php echo htmlspecialchars($mapsLink !== "" ? $mapsLink : "Not provided"); ?></td></tr>
                            <tr><td>Description &amp; Tips</td><td><?php echo nl2br(htmlspecialchars($gemDesc)); ?></td></tr>
                            <tr><td>Image Path</td><td><?php echo htmlspecialchars($imagePath); ?></td></tr>
                        </tbody>
                    </table>
                <?php elseif ($errorMessage !== ""): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                <?php else: ?>
                    <div class="alert alert-warning">No gem data submitted. Please use the <a href="add-gem.html">Add Gem Form</a>.</div>
                <?php endif; ?>

                <div class="d-flex gap-2 mt-3">
                    <a href="add-gem.html" class="btn btn-outline-primary">Add Another Gem</a>
                    <a href="search_gems.php" class="btn btn-success">View &amp; Search Gems in DB</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white mt-auto py-3 text-center">
        <div class="container">
            <p class="mb-0 small text-light">&copy; 2026 Oman Treasures - BAM-Web Crafters. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php
$conn->close();
?>