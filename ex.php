<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <p>Conte números e escolha de quanto em quanto ele quer contar</p>
        <p>Ex: Inicio é 1 e Final é 10, o incremento é 2, então ele começa 1 3 5 7 9</p>
        <form action="" method="GET">
            <label for="inicio">Inicio:</label>
            <input type="text" name="inicio" id="inicio" max="50" min="1">
            <label for="final">Final:</label>
            <input type="number" name="final" id="final" max="50" min="1">
            <label for="incremento">Incremento:</label>
            <select name="incremento" id="incremento">
                <option value="1">
                    1
                </option>
                <option value="2">
                    2
                </option>
                <option value="3">
                    3
                </option>
                <option value="4">
                    4
                </option>
                <option value="5">
                    5
                </option>
            </select>
            <input type="submit">
        </form>
        <div>
            <?php
            if (!empty($_GET["inicio"]) && !empty($_GET["final"])  && !empty($_GET["incremento"])) {
                
                $inicio = isset($_GET["inicio"]) ? (int)$_GET["inicio"] : 0;
                $final = isset($_GET["final"]) ? (int)$_GET["final"] : 1;
                $incremento = isset($_GET["incremento"]) ? (int)$_GET["incremento"] : 1;
    
                if ($incremento <= 0) {
                    $incremento = 1; // evita incremento 0
                }
    
                while ($inicio <= $final) {
                    echo $inicio . " ";
                    $inicio += $incremento; // incrementa
                }
            }
            ?>

        </div>

    </div>

</body>

</html>