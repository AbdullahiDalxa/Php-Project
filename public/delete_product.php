<?php
session_start();
require_once '../config/db.php';

// 1. Hubi in qofka soo galay uu yahay Admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die("Error: Ma lihid ogolaansho aad wax u tirtirto.");
}

// 2. Hubi in ID-ga alaabta la tirtirayo ay jirto
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // 3. Marka hore soo hel magaca sawirka si aan folder-ka 'uploads' uga tirtirno
        $stmt_img = $conn->prepare("SELECT image FROM products WHERE id = :id");
        $stmt_img->bindParam(':id', $id);
        $stmt_img->execute();
        $product = $stmt_img->fetch();

        if ($product) {
            $image_path = "uploads/" . $product['image'];
            if (file_exists($image_path)) {
                unlink($image_path); // Tirtir sawirkii ku jiray folder-ka
            }
        }

        // 4. SQL-ka tirtiraya alaabta (Prepared Statement)
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            echo "<script>alert('Alaabta waa la tirtiray!'); window.location='dashboard.php';</script>";
        }
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: dashboard.php");
}
?>