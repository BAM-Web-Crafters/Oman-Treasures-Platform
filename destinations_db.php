<?php
// Database connection and destinations CRUD handler (SELECT + INSERT)
require_once "db_connect.php";

$statusMessage = "";
$statusType = "info";

// Handle new destination insertion into destinations table
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $category = trim($_POST["destCategory"] ?? "");
    $governorate = trim($_POST["destGovernorate"] ?? "");
    $destinationName = trim($_POST["destName"] ?? "");
    $bestExperience = trim($_POST["destExperience"] ?? "");

    if ($category !== "" && $governorate !== "" && $destinationName !== "" && $bestExperience !== "") {
        $stmt = $conn->prepare("INSERT INTO destinations (category, governorate, destination_name, best_experience) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssss", $category, $governorate, $destinationName, $bestExperience);
            if ($stmt->execute()) {
                $statusMessage = "Destination \"" . htmlspecialchars($destinationName) . "\" added to database.";
                $statusType = "success";
            } else {
                $statusMessage = "Failed to insert destination: " . htmlspecialchars($stmt->error);
                $statusType = "danger";
            }
            $stmt->close();
        }
    } else {
        $statusMessage = "All destination fields are required.";
        $statusType = "warning";
    }
}

// Retrieve destinations from MySQL
$destinationsRows = [];
$sql = "SELECT destination_id, category, governorate, destination_name, best_experience FROM destinations ORDER BY destination_id ASC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $destinationsRows[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations (MySQL &amp; PHP) - Oman Treasures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.html">Oman Treasures</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link active" href="destinations_db.php">Destinations DB</a>
                <a class="nav-link" href="destinations_oop.php">OOP View</a>
                <a class="nav-link" href="itineraries_db.php">Itineraries DB</a>
                <a class="nav-link" href="search_gems.php">Search Gems</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="p-4 mb-4 rounded-3 bg-white border shadow-sm">
            <h1 class="h2 fw-bold text-primary mb-1">Destinations Directory (Database Driven)</h1>
            <p class="text-secondary mb-0">Add new destinations to MySQL and view stored destination records.</p>
        </div>

        <?php if ($statusMessage !== ""): ?>
            <div class="alert alert-<?php echo $statusType; ?>"><?php echo $statusMessage; ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white fw-semibold">Add New Destination to Database</div>
            <div class="card-body">
                <form id="destDbForm" method="POST" action="destinations_db.php" class="row g-3" novalidate>
                    <div class="col-md-6">
                        <label for="destCategory" class="form-label fw-semibold">Category</label>
                        <input type="text" class="form-control" id="destCategory" name="destCategory" required>
                    </div>
                    <div class="col-md-6">
                        <label for="destGovernorate" class="form-label fw-semibold">Governorate</label>
                        <input type="text" class="form-control" id="destGovernorate" name="destGovernorate" required>
                    </div>
                    <div class="col-md-6">
                        <label for="destName" class="form-label fw-semibold">Key Destination</label>
                        <input type="text" class="form-control" id="destName" name="destName" required>
                    </div>
                    <div class="col-md-6">
                        <label for="destExperience" class="form-label fw-semibold">Best Experience</label>
                        <input type="text" class="form-control" id="destExperience" name="destExperience" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success fw-semibold">Save Destination to MySQL</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-bold mb-0">Stored Destinations Table</h2>
                <span class="badge text-bg-primary"><?php echo count($destinationsRows); ?> records</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Governorate</th>
                                <th>Key Destination</th>
                                <th>Best Experience</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($destinationsRows as $r): ?>
                                <tr>
                                    <td><?php echo (int)$r["destination_id"]; ?></td>
                                    <td><?php echo htmlspecialchars($r["category"]); ?></td>
                                    <td><?php echo htmlspecialchars($r["governorate"]); ?></td>
                                    <td><strong><?php echo htmlspecialchars($r["destination_name"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($r["best_experience"]); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white mt-auto py-3 text-center">
        <div class="container">
            <p class="mb-0 small text-light">&copy; 2026 Oman Treasures - BAM-Web Crafters. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.getElementById("destDbForm").addEventListener("submit", function (event) {
            const fields = ["destCategory", "destGovernorate", "destName", "destExperience"];
            let valid = true;
            fields.forEach((id) => {
                const el = document.getElementById(id);
                if (el.value.trim().length < 2) {
                    el.classList.add("is-invalid");
                    el.classList.remove("is-valid");
                    valid = false;
                } else {
                    el.classList.add("is-valid");
                    el.classList.remove("is-invalid");
                }
            });
            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>