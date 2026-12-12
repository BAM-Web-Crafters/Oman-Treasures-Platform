<?php
// Database connection and itineraries CRUD handler (SELECT + INSERT)
require_once "db_connect.php";

$statusMessage = "";
$statusType = "info";

// Handle new itinerary stop insertion into itineraries table
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dayLabel = trim($_POST["itinDay"] ?? "");
    $timeSlot = trim($_POST["itinTimeSlot"] ?? "");
    $activity = trim($_POST["itinActivity"] ?? "");
    $governorate = trim($_POST["itinGovernorate"] ?? "");
    $notes = trim($_POST["itinNotes"] ?? "");

    if ($dayLabel !== "" && $timeSlot !== "" && $activity !== "" && $governorate !== "" && $notes !== "") {
        $stmt = $conn->prepare("INSERT INTO itineraries (day_label, time_slot, activity, governorate, notes) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssss", $dayLabel, $timeSlot, $activity, $governorate, $notes);
            if ($stmt->execute()) {
                $statusMessage = "Itinerary stop \"" . htmlspecialchars($activity) . "\" added to database.";
                $statusType = "success";
            } else {
                $statusMessage = "Failed to insert itinerary stop: " . htmlspecialchars($stmt->error);
                $statusType = "danger";
            }
            $stmt->close();
        }
    } else {
        $statusMessage = "All itinerary fields are required.";
        $statusType = "warning";
    }
}

// Retrieve itinerary stops from MySQL
$itineraryRows = [];
$sql = "SELECT itinerary_id, day_label, time_slot, activity, governorate, notes FROM itineraries ORDER BY itinerary_id ASC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $itineraryRows[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Itineraries (MySQL &amp; PHP) - Oman Treasures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.html">Oman Treasures</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link" href="destinations_db.php">Destinations DB</a>
                <a class="nav-link" href="destinations_oop.php">OOP View</a>
                <a class="nav-link active" href="itineraries_db.php">Itineraries DB</a>
                <a class="nav-link" href="search_gems.php">Search Gems</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="p-4 mb-4 rounded-3 bg-white border shadow-sm">
            <h1 class="h2 fw-bold text-primary mb-1">Travel Itineraries (Database Driven)</h1>
            <p class="text-secondary mb-0">Add itinerary stops to MySQL and view the stored schedule.</p>
        </div>

        <?php if ($statusMessage !== ""): ?>
            <div class="alert alert-<?php echo $statusType; ?>"><?php echo $statusMessage; ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white fw-semibold">Add New Itinerary Stop to Database</div>
            <div class="card-body">
                <form id="itinDbForm" method="POST" action="itineraries_db.php" class="row g-3" novalidate>
                    <div class="col-md-4">
                        <label for="itinDay" class="form-label fw-semibold">Day</label>
                        <input type="text" class="form-control" id="itinDay" name="itinDay" required>
                    </div>
                    <div class="col-md-8">
                        <label for="itinTimeSlot" class="form-label fw-semibold">Time Slot</label>
                        <input type="text" class="form-control" id="itinTimeSlot" name="itinTimeSlot" required>
                    </div>
                    <div class="col-md-6">
                        <label for="itinActivity" class="form-label fw-semibold">Activity / Destination</label>
                        <input type="text" class="form-control" id="itinActivity" name="itinActivity" required>
                    </div>
                    <div class="col-md-6">
                        <label for="itinGovernorate" class="form-label fw-semibold">Governorate</label>
                        <input type="text" class="form-control" id="itinGovernorate" name="itinGovernorate" required>
                    </div>
                    <div class="col-12">
                        <label for="itinNotes" class="form-label fw-semibold">Notes &amp; Advice</label>
                        <input type="text" class="form-control" id="itinNotes" name="itinNotes" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success fw-semibold">Save Stop to MySQL</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-bold mb-0">Stored Itinerary Stops Table</h2>
                <span class="badge text-bg-success"><?php echo count($itineraryRows); ?> stops</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Day</th>
                                <th>Time Slot</th>
                                <th>Activity / Destination</th>
                                <th>Governorate</th>
                                <th>Notes &amp; Advice</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($itineraryRows as $r): ?>
                                <tr>
                                    <td><?php echo (int)$r["itinerary_id"]; ?></td>
                                    <td><span class="badge text-bg-secondary"><?php echo htmlspecialchars($r["day_label"]); ?></span></td>
                                    <td><?php echo htmlspecialchars($r["time_slot"]); ?></td>
                                    <td><strong><?php echo htmlspecialchars($r["activity"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($r["governorate"]); ?></td>
                                    <td><?php echo htmlspecialchars($r["notes"]); ?></td>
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
        document.getElementById("itinDbForm").addEventListener("submit", function (event) {
            const fields = ["itinDay", "itinTimeSlot", "itinActivity", "itinGovernorate", "itinNotes"];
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