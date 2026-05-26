<?php

try {
    $conn = new mysqli("localhost", "root", "", "raffiperpus");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Clear existing data
    $conn->query("DELETE FROM why_features");
    
    // Insert new data
    $sql = "INSERT INTO why_features (title, description, image, `order`, created_at, updated_at) VALUES 
            ('Koleksi Lengkap', 'Akses ribuan e-book dalam satu platform.', '/aset/1.png', 1, NOW(), NOW()),
            ('Konten Terkurasi', 'Konten dipilih dengan kualitas terbaik.', '/aset/2.png', 2, NOW(), NOW()),
            ('Akses Mudah', 'Bisa diakses kapan saja dan di mana saja.', '/aset/3.png', 3, NOW(), NOW())";
    
    if ($conn->multi_query($sql) === TRUE) {
        echo "Records inserted successfully";
    } else {
        echo "Error: " . $conn->error;
    }
    
    $conn->close();
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage();
}
