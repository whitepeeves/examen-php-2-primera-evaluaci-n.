

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jugador1 = $_POST['jugador1'];
    $jugador2 = $_POST['jugador2'];
    $grillos = ['Migueli', 'Chemi', 'Setas', 'Rufus', 'CAMEMBERTO'];
    $apuestas = [
        'jugador1' => '',
        'jugador2' => ''
    ];

    if (isset($_POST['apuesta1'])) {
        $apuestas['jugador1'] = $_POST['apuesta1'];
    }
    
    if (isset($_POST['apuesta2'])) {
        $apuestas['jugador2'] = $_POST['apuesta2'];
    }

    if (isset($_POST['go'])) {
        header("Location: carrera.php?jugador1=$jugador1&jugador2=$jugador2&apuestas=".urlencode(json_encode($apuestas)));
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
        



    h1 {
            background-color: #cee9ff;
            
        }



        .container {
            margin-top: 50px;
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
        <h1>CRI CRI RACE
    
        </h1>
        <form action="apuestas.php" method="post">
            <table>
                <tr>
                    <th>GrilloS</th>
                    <th>P</th>
                    <th>Jugador 1 $</th>
                    <th>Jugador 2</th>
                </tr>
                <?php foreach ($grillos as $grillo): ?>
                    <tr>
                        <td><?php echo $grillo; ?></td>
                        <td><?php echo rand(1, 4); ?></td>
                        <td>
                            <input type="radio" name="apuesta1" value="<?php echo $grillo; ?>" <?php if ($apuestas['jugador1'] == $grillo) echo 'checked'; ?>>
                        </td>
                        <td>
                            <input type="radio" name="apuesta2" value="<?php echo $grillo; ?>" <?php if ($apuestas['jugador2'] == $grillo) echo 'checked'; ?>>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <input type="submit" name="go" value="GO">
        </form>
    </div>
</body>
</html>





















