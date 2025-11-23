<?php
$file = "data.txt";
if (file_exists($file)) {
    echo file_get_contents($file);
} else {
    file_put_contents($file, "مرحبا بك في PHP!");
    echo "تم إنشاء الملف.";
}
?>