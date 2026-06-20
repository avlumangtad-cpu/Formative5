<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Personal Info - GET</title>
</head>
<body>
    <div class="container p-5">
        <h2 class="mb-4">Personal Information (GET)</h2>
        <div class="card mb-4">
            <div class="card-body">
                <form action="get_personal_info.php" method="get">
                    <div class="mb-3">
                        <label for="firstname" class="form-label">First Name</label>
                        <input type="text" id="firstname" name="firstname" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="middlename" class="form-label">Middle Name</label>
                        <input type="text" id="middlename" name="middlename" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="lastname" class="form-label">Last Name</label>
                        <input type="text" id="lastname" name="lastname" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="dob" class="form-label">Date of Birth</label>
                        <input type="date" id="dob" name="dob" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" id="address" name="address" class="form-control">
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Submit (GET)</button>
                </form>
            </div>
        </div>

        <?php if(isset($_GET['submit'])): ?>
        <div class="card">
            <div class="card-body">
                <h4>Submitted Data (from $_GET)</h4>
                <p><strong>First Name:</strong> <?= htmlspecialchars($_GET['firstname'] ?? '') ?></p>
                <p><strong>Middle Name:</strong> <?= htmlspecialchars($_GET['middlename'] ?? '') ?></p>
                <p><strong>Last Name:</strong> <?= htmlspecialchars($_GET['lastname'] ?? '') ?></p>
                <p><strong>Date of Birth:</strong> <?= htmlspecialchars($_GET['dob'] ?? '') ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($_GET['address'] ?? '') ?></p>
            </div>
        </div>
        <?php endif; ?>
        <div class="mt-3">
            <a href="post_personal_info.php">Go to POST page</a> | 
            <a href="cookie_personal_info.php">Go to Cookies page</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
