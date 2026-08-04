<?php
    $idade = intval($_GET["idade"]);
    $membro = $_GET["membro"];
    $convidado = $_GET["convidado"];

    if($idade < 18) {
        echo "Entrada negada.";
    } else if($membro == "SIM" || $convidado == "SIM") {
        echo "Entrada permitida.";
    } else {
        echo "Entrada negada.";
    }
?>