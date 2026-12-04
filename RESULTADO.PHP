

<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $jugador1 = $_GET['jugador1'];
    $jugador2 = $_GET['jugador2'];
    $apuestas = json_decode(urldecode($_GET['apuestas']), true);
    $posiciones = json_decode(urldecode($_GET['posiciones']), true);
    $ganadores = [];

    foreach ($posiciones as $i => $posicion) {
        if ($posicion == 5) {
            $ganadores[] = $grillos[$i];
        }
    }


    $resultado = '';
    if (count($ganadores) == 1) {
        $resultado = "Ha ganado $ganadores[0]";

    } elseif (count($ganadores) == 2) {
        $resultado = "Ha ganado $ganadores[0] y $ganadores[1]";

    } elseif (count($ganadores) == 5) {
        $resultado = "Han ganado todos";
    } else {
        $resultado = "No ha ganado nadie";


    }
}
?>






<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>final</title>
    <style>
        body {
            text-align: center;
        }
        .container {
            margin-top: 50px;
        }

        h1 {
            background-color: #cee9ff;



        }



    </style>
</head>
<body>
    <div class="container">
        <h1>CRI CRI RACE</h1>
        <p><?php echo $resultado; ?></p>
    </div>
</body>
</html>
