<?php
// Process Traveler Inquiry & Feedback OR Newsletter Subscription from forms.html
$formType = isset($_POST["form_type"]) ? trim($_POST["form_type"]) : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission Result - Oman Treasures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.html">Oman Treasures</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link" href="forms.html">Back to Forms</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white fw-semibold py-3">
                Submitted Form Data (Processed via PHP)
            </div>
            <div class="card-body p-4">
                <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && $formType === "feedback"): ?>
                    <?php
                    $fullname = htmlspecialchars(trim($_POST["fullname"] ?? ""));
                    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
                    $interest = htmlspecialchars(trim($_POST["interest"] ?? ""));
                    $message = nl2br(htmlspecialchars(trim($_POST["message"] ?? "")));
                    ?>
                    <div class="alert alert-success">Thank you, <strong><?php echo $fullname; ?></strong>! Your feedback has been received.</div>
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Field</th>
                                <th>Submitted Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Full Name</td><td><?php echo $fullname; ?></td></tr>
                            <tr><td>Email Address</td><td><?php echo $email; ?></td></tr>
                            <tr><td>Primary Interest</td><td><?php echo $interest; ?></td></tr>
                            <tr><td>Message / Feedback</td><td><?php echo $message; ?></td></tr>
                        </tbody>
                    </table>
                <?php elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $formType === "newsletter"): ?>
                    <?php
                    $newsletterEmail = htmlspecialchars(trim($_POST["newsletter_email"] ?? ""));
                    ?>
                    <div class="alert alert-success">Subscription confirmed! Weekly hidden gems will be sent to <strong><?php echo $newsletterEmail; ?></strong>.</div>
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Field</th>
                                <th>Submitted Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Subscribed Email</td><td><?php echo $newsletterEmail; ?></td></tr>
                            <tr><td>Subscription Status</td><td>Active</td></tr>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning">No form data was submitted. Please submit a form from <a href="forms.html">Forms</a>.</div>
                <?php endif; ?>

                <a href="forms.html" class="btn btn-outline-primary mt-2">Return to Forms Page</a>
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