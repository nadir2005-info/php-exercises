<?php
try {
    $x = 0;
    if ($x == 0) {
        throw new Exception("القسمة على صفر غير ممكنة");
    }
    echo 10 / $x;
} catch (Exception $e) {
    echo "خطأ: " . $e->getMessage();
}
?>