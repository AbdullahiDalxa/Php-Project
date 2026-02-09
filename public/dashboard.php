<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Simple Online Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .product-img { height: 200px; object-fit: cover; }
        .card { transition: transform 0.2s; border: none; }
        .card:hover { transform: scale(1.02); }
        .cart-icon { font-size: 1.2rem; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4 shadow">
        <div class="container">
            <span class="navbar-brand">Simple Online Store</span>
            <div class="d-flex align-items-center">
                <?php if ($_SESSION['user_role'] !== 'admin'): ?>
                    <a href="cart.php" class="btn btn-outline-light me-3 position-relative">
                        <i class="bi bi-cart3 cart-icon"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $cart_count; ?>
                        </span>
                    </a>
                <?php endif; ?>
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="add_product.php" class="btn btn-success btn-sm me-2">+ Add Product</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2>Soo dhawaaw, <?php echo $_SESSION['user_name']; ?>!</h2>
                <span class="badge <?php echo ($_SESSION['user_role'] === 'admin') ? 'bg-danger' : 'bg-primary'; ?>">
                    Role: <?php echo strtoupper($_SESSION['user_role']); ?>
                </span>
            </div>
        </div>
        <hr>
        <h3 class="mb-4">Our Products</h3>
        <div class="row">
            <?php if (count($products) > 0): ?>
                <?php foreach($products as $p): ?>
                <div class="col-md-4 col-sm-6 mb-4" id="prod-<?php echo $p['id']; ?>">
                    <div class="card h-100 shadow-sm">
                        <?php $imagePath = !empty($p['image']) ? "uploads/" . $p['image'] : "https://via.placeholder.com/300"; ?>
                        <img src="<?php echo $imagePath; ?>" class="card-img-top product-img" alt="<?php echo $p['name']; ?>">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo $p['name']; ?></h5>
                            <p class="card-text text-muted"><?php echo substr($p['description'], 0, 80); ?>...</p>
                            <h4 class="text-primary">$<?php echo number_format($p['price'], 2); ?></h4>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                                <div class="d-flex justify-content-between">
                                    <a href="edit.php?id=<?php echo $p['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                </div>
                            <?php else: ?>
                                <a href="add_to_cart.php?id=<?php echo $p['id']; ?>#prod-<?php echo $p['id']; ?>" class="btn btn-primary w-100">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center"><div class="alert alert-warning">Weli wax alaab ah laguma darin.</div></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>