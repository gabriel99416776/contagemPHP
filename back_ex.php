<?php
$inicio = isset($_GET["inicio"]) ? (int)$_GET["inicio"] : 0;
$final = isset($_GET["final"]) ? (int)$_GET["final"] : 1;
$incremento = isset($_GET["incremento"]) ? (int)$_GET["incremento"] : 1;

if ($incremento <= 0) {
    $incremento = 1; // evita incremento 0
}

while ($inicio <= $final) {
    echo $inicio . " ";
    $inicio += $incremento; // incrementa
}
?>
