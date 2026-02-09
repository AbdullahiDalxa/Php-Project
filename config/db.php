<?php
// Database Configuration
$host     = '127.0.0.1:3307'; // Waxaan raacinay :3307 waayo waa halka uu MySQL-kaaga ka furanyahay
$db_name  = 'simple_online_store';
$username = 'root'; 
$password = '';     

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // Ka saar "//" ee halkan hoose si aad u tijaabiso
    //echo "Hambalyo! Database-ka waa lagu xirmay."; 

} catch(PDOException $e) {
    die("Xiriirka database-ka waa fashilmay: " . $e->getMessage());
}
?>