<?php
// Include database connection
require_once "db_connect.php";

$searchKeyword = trim($_GET["keyword"] ?? "");
$selectedGov = trim($_GET["governorate"] ?? "");
$selectedCat = trim($_GET["category"] ?? "");

// Build dynamic SQL SELECT query with prepared statement parameters
$sql = "SELECT gem_id, gem_title, governorate, category, maps_link, gem_desc, image_path FROM hidden_gems WHERE 1=1";
$params = [];
$types = "";

if ($searchKeyword !== "") {
    $sql .= " AND (gem_title LIKE ? OR gem_desc LIKE ?)";
    $likeTerm = "%" . $searchKeyword . "%";
    $params[] = $likeTerm;
    $params[] = $likeTerm;
    $types .= "ss";
}

if ($selectedGov !== "") {
    $sql .= " AND governorate = ?";
    $params[] = $selectedGov;
    $types .= "s";
}

if ($selectedCat !== "") {
    $sql .= " AND category = ?";
    $params[] = $selectedCat;
    $types .= "s";
}

$sql .= " ORDER BY gem_id DESC";

$stmt = $conn->prepare($sql);
$gemsResult = [];

if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $gemsResult[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Hidden Gems - Oman Treasures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">

    <!-- Responsive Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-warning text-nowrap" href="index.html">
                <img src="images/logo.png" alt="Oman Treasures Logo" width="38" height="38" class="rounded-circle bg-white p-1">
                <span>Oman Treasures</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link text-nowrap px-lg-2 small" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap px-lg-2 small" href="destinations.html">Destinations</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap px-lg-2 small" href="add-gem.html">Add Gem</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap px-lg-2 small active" href="search_gems.php">Search Gems</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap px-lg-2 small" href="destinations_oop.php">OOP View</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <!-- Page Header -->
        <div class="p-4 mb-4 rounded-3 bg-white border shadow-sm">
            <h1 class="h2 fw-bold text-primary mb-1">Search &amp; Manage Hidden Gems (SELECT)</h1>
            <p class="text-secondary mb-0">
                Search stored Omani landmarks by keyword, governorate, or category, and remove records when needed.
            </p>
        </div>

        <?php if (isset($_GET["deleted"]) && $_GET["deleted"] === "1"): ?>
            <div class="alert alert-success">
                Record <strong>#<?php echo htmlspecialchars((string)($_GET["id"] ?? "")); ?></strong> has been deleted from the database.
            </div>
        <?php endif; ?>

        <!-- Search & Filter Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white fw-semibold py-3">
                Filter Hidden Gems
            </div>
            <div class="card-body p-4">
                <form method="GET" action="search_gems.php" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="keyword" class="form-label fw-semibold">Keyword (Name or Description)</label>
                        <input type="text" class="form-control" id="keyword" name="keyword" value="<?php echo htmlspecialchars($searchKeyword); ?>" placeholder="e.g. Wadi, Fort, Sinkhole">
                    </div>

                    <div class="col-md-3">
                        <label for="governorate" class="form-label fw-semibold">Governorate</label>
                        <select class="form-select" id="governorate" name="governorate">
                            <option value="">All Governorates</option>
                            <?php
                            $govs = ["Muscat", "Dhofar", "Musandam", "A'Dakhiliyah", "North Al Batinah", "South Al Batinah", "North A'Sharqiyah", "South A'Sharqiyah", "A'Dhahirah", "Al Buraimi", "Al Wusta"];
                            foreach ($govs as $g) {
                                $sel = ($selectedGov === $g) ? "selected" : "";
                                echo '<option value="' . htmlspecialchars($g) . '" ' . $sel . '>' . htmlspecialchars($g) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="category" class="form-label fw-semibold">Category</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">All Categories</option>
                            <?php
                            $cats = ["Mountain", "Wadi", "Beach", "Heritage", "Desert", "Cave"];
                            foreach ($cats as $c) {
                                $sel = ($selectedCat === $c) ? "selected" : "";
                                echo '<option value="' . htmlspecialchars($c) . '" ' . $sel . '>' . htmlspecialchars($c) . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-2 d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-semibold">Search</button>
                        <a href="search_gems.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-bold mb-0">Matching Hidden Gems</h2>
                <span class="badge text-bg-success"><?php echo count($gemsResult); ?> found</span>
            </div>
            <div class="card-body">
                <?php if (count($gemsResult) === 0): ?>
                    <div class="alert alert-warning mb-0">No hidden gems matched your search criteria.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Landmark Name</th>
                                    <th>Governorate</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($gemsResult as $gem): ?>
                                    <tr>
                                        <td><?php echo (int)$gem["gem_id"]; ?></td>
                                        <td><strong><?php echo htmlspecialchars($gem["gem_title"]); ?></strong></td>
                                        <td><?php echo htmlspecialchars($gem["governorate"]); ?></td>
                                        <td><?php echo htmlspecialchars($gem["category"]); ?></td>
                                        <td><?php echo htmlspecialchars($gem["gem_desc"]); ?></td>
                                        <td>
                                            <a href="delete_gem.php?id=<?php echo (int)$gem["gem_id"]; ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure you want to delete this gem?');">
                                                Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white mt-auto py-3 text-center">
        <div class="container">
            <p class="mb-0 small text-light">&copy; 2026 Oman Treasures - BAM-Web Crafters. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>