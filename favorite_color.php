<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_colors'])) {
    $colors = [];
    for ($i = 1; $i <= 5; $i++) {
        $key = 'color' . $i;
        $colors[] = trim($_POST[$key] ?? '');
    }
    $_SESSION['favorite_colors'] = $colors;
    header('Location: result_colors.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Favorite Colors</title>
    <style>
        body { background: linear-gradient(180deg,#f8fafc,#e9f0ff); }
        .color-input { max-width: 420px; }
    </style>
</head>
<body>
    <div class="container p-5">
        <h2 class="mb-4">Enter Your 5 Favorite Colors</h2>
        <div class="card mb-4">
            <div class="card-body">
                <form method="post" action="favorite_color.php">
                    <div class="mb-3 color-input">
                        <label class="form-label">Favorite color 1</label>
                        <input class="form-control" name="color1" placeholder="e.g. Red">
                    </div>
                    <div class="mb-3 color-input">
                        <label class="form-label">Favorite color 2</label>
                        <input class="form-control" name="color2" placeholder="e.g. Yellow">
                    </div>
                    <div class="mb-3 color-input">
                        <label class="form-label">Favorite color 3</label>
                        <input class="form-control" name="color3" placeholder="e.g. Orange">
                    </div>
                    <div class="mb-3 color-input">
                        <label class="form-label">Favorite color 4</label>
                        <input class="form-control" name="color4" placeholder="e.g. Violet">
                    </div>
                    <div class="mb-3 color-input">
                        <label class="form-label">Favorite color 5</label>
                        <input class="form-control" name="color5" placeholder="e.g. Blue">
                    </div>
                    <button class="btn btn-success" name="send_colors" type="submit">Send colors</button>
                </form>
            </div>
        </div>
        <div>
            <a href="index.php">Back to index</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
