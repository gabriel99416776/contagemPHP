<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="GET"></form>
    <?php
    $numero = 1;
    while ($numero <= 5) {
    echo"Valor $numero: <input type='number' name='$numero' max='100' min='0' value='0'>
    <input type='submit' value='Enviar'><br>";
    $numero++;
    } ?>
    </form>
    
    

</body>

</html>