<?php
require_once '../config/db.php';
session_start();

// --- 1. QAYBTA ADD PRODUCT (In alaab cusub lagu daro) ---
if (isset($_POST['add_product'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $desc  = $_POST['description'];
    
    // Maamulka Sawirka
    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];
    $folder     = "uploads/";

    $new_image_name = time() . "_" . $image_name;
    $target_file    = $folder . $new_image_name;

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    try {
        if (move_uploaded_file($tmp_name, $target_file)) {
            $sql = "INSERT INTO products (name, price, description, image) 
                    VALUES (:name, :price, :desc, :image)";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name'  => $name,
                ':price' => $price,
                ':desc'  => $desc,
                ':image' => $new_image_name
            ]);

            echo "<script>alert('Alaabta waa la kaydiyey!'); window.location='dashboard.php';</script>";
        }
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

// --- 2. QAYBTA UPDATE PRODUCT (In alaabta wax ka beddel lagu sameeyo) ---
if (isset($_POST['update_product'])) {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $desc  = $_POST['description'];
    
    try {
        // Haddii uu qofku sawir cusub soo doortay
        if (!empty($_FILES['image']['name'])) {
            $image_name = time() . "_" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
            
            $sql = "UPDATE products SET name=:name, price=:price, description=:desc, image=:img WHERE id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name'  => $name, 
                ':price' => $price, 
                ':desc'  => $desc, 
                ':img'   => $image_name, 
                ':id'    => $id
            ]);
        } else {
            // Haddii uusan sawirka bedelin, xogta kale oo kaliya update gareey
            $sql = "UPDATE products SET name=:name, price=:price, description=:desc WHERE id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name'  => $name, 
                ':price' => $price, 
                ':desc'  => $desc, 
                ':id'    => $id
            ]);
        }
        
        echo "<script>alert('Alaabta waa la cusboonaysiiyey!'); window.location='dashboard.php';</script>";
        
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>