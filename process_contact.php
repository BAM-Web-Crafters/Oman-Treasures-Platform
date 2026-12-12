<?php
// Process Direct Contact Message from contact.html
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Confirmation - Oman Treasures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.html">Oman Treasures</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.html">Home</a>
                <a class="nav-link" href="contact.html">Back to Contact</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white fw-semibold py-3">
                Contact Message Summary (Processed via PHP)
            </div>
            <div class="card-body p-4">
                <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
                    <?php
                    $contactName = htmlspecialchars(trim($_POST["contact_name"] ?? ""));
                    $contactEmail = htmlspecialchars(trim($_POST["contact_email"] ?? ""));
                    $contactMessage = nl2br(htmlspecialchars(trim($_POST["contact_message"] ?? "")));
                    ?>
                    <div class="alert alert-success">Thank you, <strong><?php echo $contactName; ?></strong>! Your message has been sent to BAM-Web Crafters.</div>
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Field</th>
                                <th>Submitted Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Sender Name</td><td><?php echo $contactName; ?></td></tr>
                            <tr><td>Email Address</td><td><?php echo $contactEmail; ?></td></tr>
                            <tr><td>Message Content</td><td><?php echo $contactMessage; ?></td></tr>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning">No contact data received. Please fill out the <a href="contact.html">Contact Form</a>.</div>
                <?php endif; ?>

                <a href="contact.html" class="btn btn-outline-primary mt-2">Return to Contact Page</a>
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