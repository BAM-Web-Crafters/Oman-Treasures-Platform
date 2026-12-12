<?php
// Include database connection
require_once "db_connect.php";

/**
 * Class representing a single record from the destinations table.
 */
class DestinationRecord {
    private $destinationId;
    private $category;
    private $governorate;
    private $destinationName;
    private $bestExperience;

    // Constructor to initialize object properties
    public function __construct(
        $destinationId = 0,
        $category = "",
        $governorate = "",
        $destinationName = "",
        $bestExperience = ""
    ) {
        $this->setDestinationId($destinationId);
        $this->setCategory($category);
        $this->setGovernorate($governorate);
        $this->setDestinationName($destinationName);
        $this->setBestExperience($bestExperience);
    }

    // Getter and Setter for destinationId
    public function getDestinationId() {
        return $this->destinationId;
    }

    public function setDestinationId($destinationId) {
        $this->destinationId = (int)$destinationId;
    }

    // Getter and Setter for category
    public function getCategory() {
        return $this->category;
    }

    public function setCategory($category) {
        $this->category = trim((string)$category);
    }

    // Getter and Setter for governorate
    public function getGovernorate() {
        return $this->governorate;
    }

    public function setGovernorate($governorate) {
        $this->governorate = trim((string)$governorate);
    }

    // Getter and Setter for destinationName
    public function getDestinationName() {
        return $this->destinationName;
    }

    public function setDestinationName($destinationName) {
        $this->destinationName = trim((string)$destinationName);
    }

    // Getter and Setter for bestExperience
    public function getBestExperience() {
        return $this->bestExperience;
    }

    public function setBestExperience($bestExperience) {
        $this->bestExperience = trim((string)$bestExperience);
    }
}

/**
 * Function that iterates over an array of DestinationRecord objects
 * using a loop and conditional check, then renders an XHTML table.
 */
function renderDestinationsOopTable($recordsArray) {
    if (!is_array($recordsArray) || count($recordsArray) === 0) {
        echo '<div class="alert alert-warning">No destination records found in the array.</div>';
        return;
    }

    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered table-striped table-hover align-middle">';
    echo '<thead class="table-dark">';
    echo '<tr>';
    echo '<th>#</th>';
    echo '<th>ID</th>';
    echo '<th>Category</th>';
    echo '<th>Governorate</th>';
    echo '<th>Key Destination</th>';
    echo '<th>Best Experience</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    $rowNumber = 1;
    foreach ($recordsArray as $item) {
        if ($item instanceof DestinationRecord) {
            echo '<tr>';
            echo '<td>' . $rowNumber . '</td>';
            echo '<td>' . htmlspecialchars((string)$item->getDestinationId()) . '</td>';
            echo '<td>' . htmlspecialchars($item->getCategory()) . '</td>';
            echo '<td>' . htmlspecialchars($item->getGovernorate()) . '</td>';
            echo '<td><strong>' . htmlspecialchars($item->getDestinationName()) . '</strong></td>';
            echo '<td>' . htmlspecialchars($item->getBestExperience()) . '</td>';
            echo '</tr>';
            $rowNumber++;
        }
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}

// Array of DestinationRecord objects populated from MySQL
$destinationsList = [];
$sql = "SELECT destination_id, category, governorate, destination_name, best_experience FROM destinations ORDER BY destination_id ASC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $destinationsList[] = new DestinationRecord(
            $row["destination_id"],
            $row["category"],
            $row["governorate"],
            $row["destination_name"],
            $row["best_experience"]
        );
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations (PHP OOP) - Oman Treasures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.html">Oman Treasures</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link" href="destinations.html">Destinations</a>
                <a class="nav-link active" href="destinations_oop.php">OOP View</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="p-4 mb-4 rounded-3 bg-white border shadow-sm">
            <h1 class="h3 fw-bold text-primary mb-1">Destinations Object-Oriented View (PHP)</h1>
            <p class="text-secondary mb-0">
                Records retrieved from MySQL and rendered using a PHP class, an array of objects, and a custom table function.
            </p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-bold mb-0">Destinations Array of Objects</h2>
                <span class="badge text-bg-primary"><?php echo count($destinationsList); ?> records</span>
            </div>
            <div class="card-body">
                <?php renderDestinationsOopTable($destinationsList); ?>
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