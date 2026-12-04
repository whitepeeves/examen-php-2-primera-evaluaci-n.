



<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $jugador1 = $_GET['jugador1'];
    $jugador2 = $_GET['jugador2'];
    $apuestas = json_decode(urldecode($_GET['apuestas']), true);
    $grillos = ['Migueli', 'Chemi', 'Setas', 'Rufus', 'CAMEMBERT'];
    $posiciones = array_fill(0, count($grillos), 1);
    $fin = false;

}




if (isset($_POST['pasar'])) {
    foreach ($grillos as $i => $grillo) {
        $probabilidad = rand(1, 6);

        if ($probabilidad == 1) {
            $posiciones[$i]++;

        } elseif ($probabilidad == 2) {
            $posiciones[$i] += 2;
        } elseif ($probabilidad == 3) {
            $posiciones[$i] += 3;

        } elseif ($probabilidad == 4) {

            $posiciones[$i] += 4;
        }
        if ($posiciones[$i] >= 5) {
            $fin = true;

        }

    }

    if ($fin) {
        header("Location: resultado.php?jugador1=$jugador1&jugador2=$jugador2&apuestas=".urlencode(json_encode($apuestas))."&posiciones=".urlencode(json_encode($posiciones)));
        exit();

    }
}





?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRI CRI RACE</title>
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



        table {
            margin: 0 auto;
            border-collapse: collapse;
        }
        th, td {
            border: 2px solid #000;
            padding: 8px;
        }
    </style>


</head>
<body>
    <div class="container">
        <h1>CRI CRI RACE</h1>
        <table>
            <tr>
                <th>Grillo</th>
                <th>Posición</th>
            </tr>
            <?php foreach ($grillos as $i => $grillo): ?>
                <tr>
                    <td><?php echo $grillo; ?></td>
                    <td><?php echo $posiciones[$i]; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <form action="carrera.php" method="post">
            <input type="submit" name="pasar" value="Pasar">
        </form>
    </div>
</body>
</html>
```


