<?php

include("funcoes.php");

$resultado = "";

if(isset($_POST['rm'])){

    $rm = $_POST['rm'];

    // RECURSOS INICIAIS
    $energia = round($rm / 2);
    $agua = round($energia * 0.15);
    $combustivel = round(($energia * 0.10) + ($agua * 0.40));

    // FASE MONTANHA
    $distancia = 42;
    $altitude = 1800;
    $dificuldade = 4;

    // CONSUMOS
    $consumoEnergia = $distancia * $dificuldade * 2;
    $consumoAgua = $distancia * 3;
    $consumoCombustivel = (($altitude / 100) * 12);

    // RECURSOS FINAIS
    $energiaFinal = $energia - $consumoEnergia;
    $aguaFinal = $agua - $consumoAgua;
    $combustivelFinal = $combustivel - $consumoCombustivel;

    // ALERTAS
    $alerta = "";

    if($energiaFinal < ($energia * 0.30)){
        $alerta .= "Penalidade de 20 pontos <br>";
    }

    if($aguaFinal <= 10){
        $alerta .= "ALERTA DE DESIDRATAÇÃO <br>";
    }

    if($combustivelFinal < 0){
        $alerta .= "MISSÃO FALHOU <br>";
    }

    // SALVAR JSON
    salvarJson($rm, $energiaFinal, $aguaFinal, $combustivelFinal);

    // SALVAR TXT
    salvarTxt($rm, $energiaFinal, $aguaFinal, $combustivelFinal);

    // RESULTADO
    $resultado = "

    <h3>Recursos Iniciais</h3>

    Energia: $energia <br>
    Água: $agua <br>
    Combustível: $combustivel <br><br>

    <h3>Missão Montanha</h3>

    Distância: $distancia <br>
    Dificuldade: $dificuldade <br>
    Altitude: $altitude <br><br>

    Consumo Energia: $consumoEnergia <br>
    Consumo Água: $consumoAgua <br>
    Consumo Combustível: $consumoCombustivel <br><br>

    <h3>Recursos Finais</h3>

    Energia Final: $energiaFinal <br>
    Água Final: $aguaFinal <br>
    Combustível Final: $combustivelFinal <br><br>

    $alerta
    ";
}

?>

<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Missão Montanha</title>

    <link rel='stylesheet' href='style.css'>
</head>
<body>

<div class='box'>

    <h1>Selva</h1>

    <form method='POST'>

        <input type='number' name='rm' placeholder='Digite seu RM' required>

        <button type='submit'>Calcular</button>

    </form>

    <div class='resultado'>
        <?php echo $resultado; ?>
    </div>

</div>

</body>
</html>