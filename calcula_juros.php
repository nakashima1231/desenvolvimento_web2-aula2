<?php
    $capital = intval($_GET["capital"]);
    $taxa = intval($_GET["taxa"]) / 100;
    $tempo = intval($_GET["tempo"]);

    $total = $capital * $taxa * $tempo;

    echo "Total de juros: R$ " . $total . "<br>";
?>