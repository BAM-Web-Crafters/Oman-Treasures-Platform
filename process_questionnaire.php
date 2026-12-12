<?php
// Process Visitor Experience Questionnaire from questionnaire.html
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questionnaire Summary - Oman Treasures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.html">Oman Treasures</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link" href="questionnaire.html">Back to Questionnaire</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-success text-white fw-semibold py-3">
                Visitor Questionnaire Response (Processed via PHP)
            </div>
            <div class="card-body p-4">
                <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
                    <?php
                    $visitorName = htmlspecialchars(trim($_POST["visitorName"] ?? ""));
                    $visitorPhone = htmlspecialchars(trim($_POST["visitorPhone"] ?? ""));
                    $rating = htmlspecialchars(trim($_POST["rating"] ?? "Not specified"));
                    $interestsArray = $_POST["interests"] ?? [];
                    $interestsText = !empty($interestsArray)
                        ? htmlspecialchars(implode(", ", $interestsArray))
                        : "None selected";
                    $comments = nl2br(htmlspecialchars(trim($_POST["feedbackComments"] ?? "")));
                    ?>
                    <div class="alert alert-success">Thank you, <strong><?php echo $visitorName; ?></strong>! Your validated questionnaire has been recorded.</div>
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Question / Field</th>
                                <th>Your Response</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Full Name</td><td><?php echo $visitorName; ?></td></tr>
                            <tr><td>Omani Mobile Number</td><td><?php echo $visitorPhone; ?></td></tr>
                            <tr><td>Helpfulness Rating</td><td><?php echo $rating; ?></td></tr>
                            <tr><td>Preferred Hidden Gems</td><td><?php echo $interestsText; ?></td></tr>
                            <tr><td>Suggestions &amp; Comments</td><td><?php echo $comments; ?></td></tr>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning">No questionnaire submitted. Please complete the <a href="questionnaire.html">Questionnaire</a>.</div>
                <?php endif; ?>

                <a href="questionnaire.html" class="btn btn-outline-success mt-2">Return to Questionnaire</a>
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