<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Personal Info - POST</title>
</head>
<body>
    <div class="container p-5">
        <h2 class="mb-4">Personal Information (POST)</h2>
        <div class="card mb-4">
            <div class="card-body">
                <form action="post_personal_info.php" method="post">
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
                    <button type="submit" name="submit" class="btn btn-primary">Submit (POST)</button>
                </form>
            </div>
        </div>

        <?php if(isset($_POST['submit'])): ?>
        <div class="card">
            <div class="card-body">
                <h4>Submitted Data (from $_POST)</h4>
                <p><strong>First Name:</strong> <?= htmlspecialchars($_POST['firstname'] ?? '') ?></p>
                <p><strong>Middle Name:</strong> <?= htmlspecialchars($_POST['middlename'] ?? '') ?></p>
                <p><strong>Last Name:</strong> <?= htmlspecialchars($_POST['lastname'] ?? '') ?></p>
                <p><strong>Date of Birth:</strong> <?= htmlspecialchars($_POST['dob'] ?? '') ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($_POST['address'] ?? '') ?></p>
            </div>
        </div>
        <?php endif; ?>
        <div class="mt-3">
            <a href="get_personal_info.php">Go to GET page</a> | 
            <a href="cookie_personal_info.php">Go to Cookies page</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
