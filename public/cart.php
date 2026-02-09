<?php
session_start();
require_once '../config/db.php';

// Maareynta kordhinta iyo dhimista (+ iyo -)
if (isset($_GET['action'])) {
    $id = $_GET['id'];
    if ($_GET['action'] == 'plus') {
        $_SESSION['cart'][$id]++;
    } elseif ($_GET['action'] == 'minus') {
        $_SESSION['cart'][$id]--;
        if ($_SESSION['cart'][$id] < 1) unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit();
}

$total_price = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Orders - Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Your Orders 🛒</h2>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Back to Home</a>
        </div>
        <hr>
        
        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="table-responsive">
                <table class="table bg-white shadow-sm rounded">
                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach ($_SESSION['cart'] as $id => $qty): 
                            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
                            $stmt->execute([$id]);
                            $p = $stmt->fetch();
                            if (!$p) continue; // Haddii alaabta la tirtiray iyadoo cart-ka ku jirta
                            
                            $subtotal = $p['price'] * $qty;
                            $total_price += $subtotal;
                        ?>
                        <tr>
                            <td><?php echo $p['name']; ?></td>
                            <td>$<?php echo number_format($p['price'], 2); ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <a href="cart.php?action=minus&id=<?php echo $id; ?>" class="btn btn-sm btn-danger px-2">-</a>
                                    <span class="mx-3 fw-bold"><?php echo $qty; ?></span>
                                    <a href="cart.php?action=plus&id=<?php echo $id; ?>" class="btn btn-sm btn-success px-2">+</a>
                                </div>
                            </td>
                            <td class="fw-bold">$<?php echo number_format($subtotal, 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="text-end mt-4 mb-5 p-4 bg-white shadow-sm rounded border">
                <h4 class="mb-3">Total Amount: <span class="text-primary">$<?php echo number_format($total_price, 2); ?></span></h4>
                <hr>
                
                <div class="d-flex justify-content-end gap-2">
                    <a href="dashboard.php" class="btn btn-lg btn-secondary">
                        <i class="bi bi-arrow-left"></i> Continue Shopping
                    </a>
                    <a href="place_order.php" class="btn btn-lg btn-primary">
                        Order Now <i class="bi bi-check2-circle"></i>
                    </a>
                </div>
            </div>

        <?php else: ?>
            <div class="alert alert-warning text-center py-5 shadow-sm">
                <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
                <h3 class="mt-3">Your Cart is Empty!</h3>
                <p class="text-muted">Umuuqato inaadan weli wax alaab ah dooran.</p>
                <a href="dashboard.php" class="btn btn-primary btn-lg mt-3">Go to Store & Shop Now</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>