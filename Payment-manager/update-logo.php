<?php
    // PHP code to handle the logo update
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['logo'])) {
        $target_dir = "public/";
        $target_file = $target_dir . "logo.png";
        
        // Check if image file is actual image
        $check = getimagesize($_FILES["logo"]["tmp_name"]);
        if ($check === false) {
            echo "<script>alert('File is not an image.');</script>";
        } 
        // Check file size (2MB max)
        elseif ($_FILES["logo"]["size"] > 2000000) {
            echo "<script>alert('Sorry, your file is too large (max 2MB).');</script>";
        } 
        // Allow certain file formats
        else {
            $imageFileType = strtolower(pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION));
            if (!in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
                echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.');</script>";
            } else {
                // Delete old logo if exists
                if (file_exists($target_file)) {
                    unlink($target_file);
                }
                
                // Move uploaded file to target location
                if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
                    echo "<script>
                        alert('Logo updated successfully!');
                        // Force refresh the logo
                        document.getElementById('main-logo').src = 'logo.png';
                    </script>";
                } else {
                    echo "<script>alert('Sorry, there was an error uploading your file.');</script>";
                }
            }
        }
    }
    ?>