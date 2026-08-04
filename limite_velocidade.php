<?php

    $velocidade = floatval($_GET["velocidade"]);
    $limite = floatval($_GET["limite"]);

    if($velocidade < $limite) {
        echo "direcao segura";
    }

    if($velocidade > $limite) {
        echo "gerar multa";
    }

?>