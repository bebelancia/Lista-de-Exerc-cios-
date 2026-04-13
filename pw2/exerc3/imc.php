<?php

    //print_r($_POST);

    $peso = $_POST["peso"];
    $altura = $_POST["altura"];


    $indice = $peso/ ($altura * $altura);

    echo "Resultado:" .$indice;



?>