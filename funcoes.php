<?php

function salvarJson($rm, $energia, $agua, $combustivel){

    $dados = [
        "RM" => $rm,
        "Energia" => $energia,
        "Agua" => $agua,
        "Combustivel" => $combustivel
    ];

    file_put_contents("missao.json", json_encode($dados));
}

function salvarTxt($rm, $energia, $agua, $combustivel){

    $texto = "RM: $rm | Energia: $energia | Agua: $agua | Combustivel: $combustivel \n";

    file_put_contents("historico.txt", $texto, FILE_APPEND);
}

?>
