<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die("Error: Ma lihid ogolaansho aad halkan ku gasho.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Online Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center"> <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Ku dar Alaab Cusub</h4>
                    </div>
                    <div class="card-body">
                        <form action="product_process.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Magaca Alaabta</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Qiimaha ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sawirka Alaabta</label>
                                <input type="file" name="image" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sharaxaad (Description)</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="add_product" class="btn btn-success">Save Product</button>
                                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>