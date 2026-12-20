<?php
    $conn = mysqli_connect('localhost', 'root', '', 'korona');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Korona gór polskich</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <div class="flex">
        <header id="naglowek1">
            <img src="logo.png" alt="Logo">
        </header>
        <header id="naglowek2">
            <h1>Korona Gór Polskich</h1>
        </header>
    </div>
    <main>
        <?php
            $id = $_GET['id'];
            $sql3 = "SELECT `plik`, `nazwa`, `wysokosc`, `pasmo`, `opis` FROM `szczyty` JOIN `opis` ON `opis`.`szczyty_id`=`szczyty`.`id` WHERE `szczyty`.`id` = $id;";
            $query3 = mysqli_query($conn, $sql3);
            while($line=mysqli_fetch_array($query3)){
                echo "<img src='{$line['plik']}' alt='szczyt'><h2>{$line['nazwa']}</h2><h3>wysokość: {$line['wysokosc']} metrów n.p.m.</h3><h3>pasmo górskie: {$line['pasmo']}</h3><p>{$line['opis']}</p>";
            }
        ?>
    </main>
    <section>
        <?php
            $sql2 = "SELECT `plik`, `nazwa` FROM `szczyty` LIMIT 10;";
            $query2 = mysqli_query($conn, $sql2);
            while($line=mysqli_fetch_array($query2)){
                echo "<img src='{$line['plik']}' alt='{$line['nazwa']}' class='miniatury'>";
            }
        ?>
    </section>
    <div class="flex">
        <footer id="stopka1">
            <h3>Kontakt</h3>
            <ul>
                <li>Zadzwoń do nas: 111 222 333</li>
                <li><a href="mailto:korona@gory.pl">Napisz do nas</a></li>
            </ul>
        </footer>
        <footer id="stopka2">
            <h3>&#169; Wykonane przez: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important;">MateuszAM</a></h3>
        </footer>
    </div>
</body>
</html>
<?php
    mysqli_close($conn);
?>