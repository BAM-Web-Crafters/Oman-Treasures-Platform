<?php
// Include database connection
require_once "db_connect.php";

$gemId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$deletedSuccess = false;
$errorMessage = "";
$deletedTitle = "";

if ($gemId > 0) {
    // Fetch record details before deletion so we can show confirmation summary
    $selectStmt = $conn->prepare("SELECT gem_title, governorate, category FROM hidden_gems WHERE gem_id = ?");
    if ($selectStmt) {
        $selectStmt->bind_param("i", $gemId);
        $selectStmt->execute();
        $res = $selectStmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $deletedTitle = $row["gem_title"];
        }
        $selectStmt->close();
    }

    // Execute DELETE statement
    $delStmt = $conn->prepare("DELETE FROM hidden_gems WHERE gem_id = ?");
    if ($delStmt) {
        $delStmt->bind_param("i", $gemId);
        if ($delStmt->execute() && $delStmt->affected_rows > 0) {
            $deletedSuccess = true;
        } else {
            $errorMessage = "No record found with ID #" . $gemId . " or it was already deleted.";
        }
        $delStmt->close();
    } else {
        $errorMessage = "Failed to prepare delete query: " . $conn->error;
    }
} else {
    $errorMessage = "Invalid or missing Gem ID.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Gem Result - Oman Treasures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.html">Oman Treasures</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link" href="search_gems.php">Search Gems</a>
                <a class="nav-link" href="add-gem.html">Add Gem</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-danger text-white fw-semibold py-3">
                Database Record Deletion Result (DELETE)
            </div>
            <div class="card-body p-4">
                <?php if ($deletedSuccess): ?>
                    <div class="alert alert-success">
                        Record <strong>#<?php echo (int)$gemId; ?></strong>
                        <?php if ($deletedTitle !== ""): ?>
                            (<strong><?php echo htmlspecialchars($deletedTitle); ?></strong>)
                        <?php endif; ?>
                        has been permanently removed from <code>hidden_gems</code>.
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning"><?php echo htmlspecialchars($errorMessage); ?></div>
                <?php endif; ?>

                <div class="d-flex gap-2 mt-3">
                    <a href="search_gems.php" class="btn btn-primary">Back to Search &amp; Gems Table</a>
                    <a href="add-gem.html" class="btn btn-outline-success">Add New Gem</a>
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