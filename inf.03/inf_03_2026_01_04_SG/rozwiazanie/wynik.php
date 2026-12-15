<?php
    $conn = mysqli_connect('localhost', 'root', '', 'matura');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matura</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>System informacji dla maturzystów</h1>
    </header>
    <aside>
        <img src="ma.jpg" alt="matura"><br>
        <img src="tu.jpg" alt="matura"><br>
        <img src="ra.jpg" alt="matura">
    </aside>
    <section id="pierwszaSekca">
        <?php
            echo "<h2>".$_GET['imie']." ".$_GET['nazwisko']."</h2>";
            $sql0 = "SELECT `rok`, `sesja`, `przedmiot`, `punkty` FROM `arkusz` a JOIN `wynik` w ON `a`.`symbol` = `w`.`symbol` WHERE `maturzysta_id` = {$_GET['id']};";
            $ask0 = mysqli_query($conn, $sql0);
            while($line = mysqli_fetch_assoc($ask0)){
                echo "<h3>".$line['rok']." ".$line['sesja']."</h3>";
                echo "<p>".$line['przedmiot']." ".$line['punkty']."</p>";
            }
        ?>
    </section>
    <section id="drugaSekcja">
        <div class="blok" id="przedmioty">
            <h4>Przedmioty</h4>
            <?php
                $sql1 = "SELECT DISTINCT `przedmiot` FROM `arkusz`;";
                $ask1 = mysqli_query($conn, $sql1);
                while($line = mysqli_fetch_assoc($ask1)){
                    echo $line['przedmiot']." ";
                }
            ?>
        </div>
        <div class="blok" id="lata">
            <h4>Lata</h4>
            <?php
                $sql2 = "SELECT min(`rok`), max(`rok`) FROM `arkusz`;";
                $ask2 = mysqli_query($conn, $sql2);
                while($line = mysqli_fetch_row($ask2)){
                    echo $line[0]." - ".$line[1];
                }
            ?>
        </div>
        <div class="blok" id="najlepszyWynik">
            <h4>Najlepszy wynik</h4>
            <?php
                $sql3 = "SELECT `maturzysta_id`, AVG(`punkty`) AS 'Wynik' FROM `wynik` GROUP BY `maturzysta_id` ORDER BY `Wynik` DESC LIMIT 1;";
                $ask3 = mysqli_query($conn, $sql3);
                while($line = mysqli_fetch_row($ask3)){
                    echo $line[1]."%";
                }
            ?>
        </div>
        <div class="blok" id="najgorszyWynik">
            <h4>Najgorszy wynik</h4>
            <?php
                $sql4 = "SELECT `maturzysta_id`, AVG(`punkty`) AS 'Wynik' FROM `wynik` GROUP BY `maturzysta_id` ORDER BY `Wynik` ASC LIMIT 1;";
                $ask4 = mysqli_query($conn, $sql4);
                while($line = mysqli_fetch_row($ask4)){
                    echo $line[1]."%";
                }
            ?>
        </div>
    </section>
    <footer>
        <p>Stronę wykonał: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important;">MateuszAM</a></p>
    </footer>
</body>
</html>
<?php
    mysqli_close($conn);
?>