<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die("Error: Ma lihid ogolaansho.");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $p = $stmt->fetch();
} else {
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - Online Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark text-center">
                        <h4>Wax ka bedel Alaabta</h4>
                    </div>
                    <div class="card-body">
                        <form action="product_process.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Magaca Alaabta</label>
                                <input type="text" name="name" class="form-control" value="<?php echo $p['name']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Qiimaha ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $p['price']; ?>" required>
                            </div>
                            <div class="mb-3 text-center">
                                <img src="uploads/<?php echo $p['image']; ?>" width="100" class="mb-2 border">
                                <input type="file" name="image" class="form-control">
                                <small class="text-muted">Haddii aadan sawirka bedeleynin, meeshan iska dhaaf.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sharaxaad</label>
                                <textarea name="description" class="form-control" rows="3"><?php echo $p['description']; ?></textarea>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="update_product" class="btn btn-warning text-dark fw-bold">Update Product</button>
                                <a href="dashboard.php" class="btn btn-secondary">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>