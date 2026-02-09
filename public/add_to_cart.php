<?php
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    
    // Dib ugu celi dashboard-ka iyo isla halkii alaabtu tiilay
    header("Location: dashboard.php#prod-" . $id);
    exit();
}

header("Location: dashboard.php");
exit();
?>