<?php
session_start();
// 1. Faaruqi Cart-ka
unset($_SESSION['cart']);

// 2. Soo saar fariin ka dibna u dir Dashboard-ka
echo "<script>
    alert('Successfully Ordered!');
    window.location.href = 'dashboard.php';
</script>";
?>