<?php
function calculerMoyenne($notes) {
    $somme = array_sum($notes);
    return $somme / count($notes);
}
$notes = [12, 15, 18, 10];
echo "المتوسط = " . calculerMoyenne($notes);
?>