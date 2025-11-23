<?php
session_start();
$_SESSION["username"] = "Nadir";
setcookie("lang", "ar", time() + 3600);
echo "الجلسة: " . $_SESSION["username"] . "<br>";
echo "الكوكي: " . $_COOKIE["lang"];
?>