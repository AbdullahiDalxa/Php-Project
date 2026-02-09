<?php
// Waxaan soo kaxaysanaynaa xiriirka database-ka
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Password-ka oo la qariyo (Hashing) si uusan u muuqan (Security)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // SQL-ka anagoo isticmaalayna Prepared Statements
        $sql = "INSERT INTO users (fullname, email, password) VALUES (:fullname, :email, :password)";
        $stmt = $conn->prepare($sql);
        
        // Isku xirka xogta iyo SQL-ka
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);

        if ($stmt->execute()) {
            echo "<script>alert('Account-ka waa la sameeyay!'); window.location='login.php';</script>";
        }
    } catch(PDOException $e) {
        if ($e->getCode() == 23000) { // Haddii email-ku horey u jiray
            echo "Error: Email-kan horey ayaa loo isticmaalay.";
        } else {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>