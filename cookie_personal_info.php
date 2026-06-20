<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $firstname = trim($_POST['firstname'] ?? '');
    $middlename = trim($_POST['middlename'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');

    $t1 = time() + 10; // 10 seconds
    $t2 = time() + 20; // 20 seconds
    $t3 = time() + 30; // 30 seconds

    setcookie('firstname', $firstname, $t1, '/');
    setcookie('middlename', $middlename, $t2, '/');
    setcookie('lastname', $lastname, $t3, '/');

    header('Location: cookie_personal_info.php?f_exp=' . $t1 . '&m_exp=' . $t2 . '&l_exp=' . $t3);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Cookie Personal Info</title>
    <style>
        .count { font-weight: 600; }
    </style>
</head>
<body class="p-5">
    <div class="container">
        <h2 class="mb-4">Set Personal Info Cookies</h2>
        <div class="card mb-4">
            <div class="card-body">
                <form method="post" action="cookie_personal_info.php">
                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input class="form-control" name="firstname" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Middle Name</label>
                        <input class="form-control" name="middlename" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input class="form-control" name="lastname" />
                    </div>
                    <button class="btn btn-primary" name="submit" type="submit">Set Cookies</button>
                </form>
            </div>
        </div>

        <?php if (isset($_GET['f_exp']) || isset($_COOKIE['firstname']) || isset($_COOKIE['middlename']) || isset($_COOKIE['lastname'])): ?>
        <div class="card">
            <div class="card-body">
                <h4>Cookie Status</h4>
                <p><strong>First Name:</strong> <span id="firstVal"><?= htmlspecialchars($_COOKIE['firstname'] ?? '') ?></span> — <span class="count" id="firstCount">loading...</span></p>
                <p><strong>Middle Name:</strong> <span id="midVal"><?= htmlspecialchars($_COOKIE['middlename'] ?? '') ?></span> — <span class="count" id="midCount">loading...</span></p>
                <p><strong>Last Name:</strong> <span id="lastVal"><?= htmlspecialchars($_COOKIE['lastname'] ?? '') ?></span> — <span class="count" id="lastCount">loading...</span></p>
                <p class="text-muted">Cookies are created to expire after 10s (firstname), 20s (middlename), 30s (lastname). This view updates every second.</p>
            </div>
        </div>
        <?php endif; ?>

        <div class="mt-3">
            <a href="index.php">Back to index</a>
        </div>
    </div>

<script>
// Read expiry timestamps from query string (passed on redirect)
function qs(name) {
    const url = new URL(window.location.href);
    return url.searchParams.get(name);
}

const fExp = parseInt(qs('f_exp') || '0', 10);
const mExp = parseInt(qs('m_exp') || '0', 10);
const lExp = parseInt(qs('l_exp') || '0', 10);

function getCookie(name) {
    const v = document.cookie.match('(^|;)\\s*' + name + '\\s*=\\s*([^;]+)');
    return v ? decodeURIComponent(v.pop()) : '';
}

function update() {
    const now = Math.floor(Date.now() / 1000);

    const first = getCookie('firstname');
    const mid = getCookie('middlename');
    const last = getCookie('lastname');

    document.getElementById('firstVal').textContent = first || '';
    document.getElementById('midVal').textContent = mid || '';
    document.getElementById('lastVal').textContent = last || '';

    if (fExp) {
        const r = fExp - now;
        document.getElementById('firstCount').textContent = r > 0 ? r + 's remaining' : 'Expired';
    }
    if (mExp) {
        const r = mExp - now;
        document.getElementById('midCount').textContent = r > 0 ? r + 's remaining' : 'Expired';
    }
    if (lExp) {
        const r = lExp - now;
        document.getElementById('lastCount').textContent = r > 0 ? r + 's remaining' : 'Expired';
    }
}

setInterval(update, 1000);
update();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
