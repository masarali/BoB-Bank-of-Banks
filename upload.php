<?php
// SETTINGS
// Relative path to the storage folder we created earlier
$target_dir = "../storage/uploads/";
$uploadOk = 1;
$message = "";
$messageType = ""; // success or danger

// HANDLE UPLOAD
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["document"])) {
    
    $target_file = $target_dir . basename($_FILES["document"]["name"]);
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // VULNERABILITY: We are NOT checking the extension strictly.
    // We are also NOT renaming the file.
    
    // Check if file was actually uploaded
    if (move_uploaded_file($_FILES["document"]["tmp_name"], $target_file)) {
        $message = "<strong>Success!</strong> Document uploaded successfully. verification pending.";
        $messageType = "success";
        
        // INTENTIONAL LEAK: Tell the attacker exactly where the file is
        // In a real attack, they would guess this, but for teaching, this helps.
        $uploadedPath = "/html/storage/uploads/" . basename($_FILES["document"]["name"]);
        $message .= "<br>File accessible at: <a href='$uploadedPath' target='_blank'>$uploadedPath</a>";
    } else {
        $message = "<strong>Error!</strong> There was an error uploading your file. Check folder permissions.";
        $messageType = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Document Upload | Bank of Banks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: #003366; }
        .card { border: none; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .btn-primary { background-color: #003366; border: none; }
        .btn-primary:hover { background-color: #002244; }
        .upload-icon { font-size: 48px; color: #003366; margin-bottom: 15px; }
        .disclaimer { font-size: 0.85rem; color: #6c757d; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-expand-lg mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <strong>Bank of Banks</strong> | Secure Portal
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 mt-5">
                    <div class="text-center">
                        <div class="upload-icon">📂</div>
                        <h3 class="mb-3">KYC Document Verification</h3>
                        <p class="text-muted">Please upload your ID or Passport for account verification.</p>
                    </div>

                    <?php if($message): ?>
                        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="document" class="form-label fw-bold">Select Document</label>
                            <input class="form-control" type="file" id="document" name="document" required>
                            <div class="form-text text-danger">
                                * Only .JPG, .PNG, and .PDF files are allowed (Max 5MB).
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Secure Upload</button>
                        </div>
                    </form>

                    <div class="mt-4 border-top pt-3 text-center">
                        <p class="disclaimer">
                            <small>Your data is encrypted with 256-bit SSL security. Access is restricted to authorized personnel only ;).</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
