<?php
require 'db.php';

// CONFIG: Max file size (10MB in bytes)
$maxFileSize = 10 * 1024 * 1024; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $qty = $_POST['qty'];
    $notes = $_POST['notes'];

    $uploadedFiles = [];
    $targetDir = "uploads/";
    
    // RESTRICTION: ONLY PDF
    $allowedTypes = ['pdf']; 

    // Count files
    $totalCount = count($_FILES['files']['name']);
    
    // --- 1. VALIDATION LOOP ---
    for ($i = 0; $i < $totalCount; $i++) {
        $fileName = $_FILES['files']['name'][$i];
        $fileSize = $_FILES['files']['size'][$i];
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Check if user actually selected a file
        if ($fileName != "") {
            // Rule 1: Check File Size (10MB Limit)
            if ($fileSize > $maxFileSize) {
                $msg = "File '$fileName' is too large! Max size is 10MB.";
                header("Location: index.php?error=" . urlencode($msg));
                exit();
            }

            // Rule 2: Check File Type (PDF Only)
            if (!in_array($fileType, $allowedTypes)) {
                $msg = "Invalid format: '$fileName'. Only PDF files are allowed!";
                header("Location: index.php?error=" . urlencode($msg));
                exit();
            }
        }
    }

    // --- 2. UPLOAD LOOP ---
    for ($i = 0; $i < $totalCount; $i++) {
        $fileName = basename($_FILES['files']['name'][$i]);
        if ($fileName != "") {
            // Add timestamp to filename to prevent duplicates
            $targetFilePath = $targetDir . time() . "_" . $i . "_" . $fileName; 
            
            if (move_uploaded_file($_FILES['files']['tmp_name'][$i], $targetFilePath)) {
                $uploadedFiles[] = basename($targetFilePath);
            }
        }
    }

    // --- 3. SAVE TO DB ---
    if (!empty($uploadedFiles)) {
        // Save as comma-separated string: "file1.pdf,file2.pdf"
        $filesString = implode(',', $uploadedFiles);

        $sql = "INSERT INTO orders (customer_name, phone_number, file_name, paper_size, print_color, quantity, instructions) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $phone, $filesString, $size, $color, $qty, $notes]);
        
        header("Location: index.php?status=success");
        exit();
    } else {
        header("Location: index.php?error=Upload failed. No valid files found.");
        exit();
    }
}
?>