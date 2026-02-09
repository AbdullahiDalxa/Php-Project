<?php
// 1. Bilow Session-ka si uu nidaamku kuu xasuusto
session_start();

// 2. Soo kaxayso xiriirka database-ka
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    try {
        // 3. Raadi isticmaalaha leh email-kan (Prepared Statement)
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 4. Hubi haddii uu jiro iyo haddii password-ka sirtu is leeyahay
        if ($user && password_verify($password, $user['password'])) {
            // Xogta muhiimka ah ku keydi Session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_role'] = $user['role'];

            // Haddii uu sax yahay, u dir Dashboard-ka (oo aan hadda dhisayno)
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Email ama Password khaldan!'); window.location='login.php';</script>";
        }
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>