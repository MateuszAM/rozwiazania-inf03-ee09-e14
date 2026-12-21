<?php
    $conn = mysqli_connect('localhost', 'root', '', 'islandia');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Islandia</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1><a href="islandia.php">Zwiedzaj Islandię</a></h1>
    </header>
    <aside>
        <h3>Do zwiedzania</h3>
        <ul>
            <li>Wodospady:
                <ol>
                    <?php
                        $sql1 = "SELECT `nazwa` FROM `obiekty` WHERE `panstwo` = 'islandia' AND `idRodzaj` = 10;";
                        $query1 = mysqli_query($conn, $sql1);
                        while($row = mysqli_fetch_row($query1)){
                            echo "<li>{$row[0]}</li>";
                        }
                    ?>
                </ol>
            </li>
            <li>Siedliska zwierząt:
                <ol>
                    <?php
                        $sql2 = "SELECT `nazwa` FROM `obiekty` WHERE `panstwo` = 'islandia' AND `idRodzaj` = 14;";
                        $query2 = mysqli_query($conn, $sql2);
                        while($row = mysqli_fetch_row($query2)){
                            echo "<li>{$row[0]}</li>";
                        }
                    ?>
                </ol>
            </li>
        </ul>
    </aside>
    <main>
        <h2>Opis miejsca</h2>
        <section>
            <?php
                $idObiekt = $_GET['idObiekt'];
                $sql4 = "SELECT `plik`, `nazwa`, `nazwaCechy`, `wartoscCechy`, `opis`, `rodzaj` FROM `obiekty` JOIN `rodzaje` ON `rodzaje`.`idRodzaj`=`obiekty`.`idRodzaj` WHERE `idObiekt` = $idObiekt;";
                $query4 = mysqli_query($conn, $sql4);
                while($line = mysqli_fetch_assoc($query4)){
                    echo "<img src='{$line['plik']}' alt='{$line['nazwa']}'><h2>{$line['nazwa']}</h2><h3>{$line['rodzaj']}</h3><p>{$line['nazwaCechy']}: {$line['wartoscCechy']}</p><p>{$line['opis']}</p>";
                }
            ?>
        </section>
    </main>
    <footer>
        <hr>
        <p>Autor: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important;">MateuszAM</a></p>
    </footer>
</body>
</html>
<?php
    mysqli_close($conn);
?>