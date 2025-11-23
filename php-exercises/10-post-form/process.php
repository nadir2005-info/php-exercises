<?php
if (!empty($_POST['name'])) {
    echo "أهلاً " . htmlspecialchars($_POST['name']);
} else {
    echo "الرجاء إدخال الاسم.";
}
?>