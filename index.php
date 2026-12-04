
z
<!DOCTYPE html>
<html lang="es">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRI CRI RACE</title>
    <style>
        body {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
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
        <br>
        Jugadores
        <br>
        <form action="apuestas.php" method="post">
            <label for="jugador1">Jugador 1:</label>
            <input type="text" id="jugador1" name="jugador1" required><br><br>
            <label for="jugador2">Jugador 2:</label>
            <input type="text" id="jugador2" name="jugador2" required><br><br>
            <input type="submit" value="Empezar">
        </form>
    </div>
</body>
</html>
