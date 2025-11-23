<?php
if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $upload_dir = "uploads/";
    $target = $upload_dir . basename($file["name"]);
    if (move_uploaded_file($file["tmp_name"], $target)) {
        echo "تم رفع الملف بنجاح.";
    } else {
        echo "فشل في رفع الملف.";
    }
}
?>