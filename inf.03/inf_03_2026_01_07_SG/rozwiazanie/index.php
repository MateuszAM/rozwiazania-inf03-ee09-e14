<?php
    $conn = mysqli_connect('localhost', 'root', '', 'pogoda');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pogoda</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header id="naglowek1">
        <img src="slonce.png" alt="Słonecznie">
    </header>
    <header id="naglowek2">
        <h1>Pogoda w Europie</h1>
    </header>
    <main>
        <section id="sekcjaLewa">
            <h2>Temperatury w lipcu</h2>
            <table>
                <thead>
                    <tr>
                        <th>Miasto</th>
                        <th>Kraj</th>
                        <th>Temperatura</th>
                        <th>Pogoda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql1 = "SELECT `nazwa`, `kraj`, `temperatura` FROM `pomiary` JOIN `miejscowosc` ON `miejscowosc`.`id`=`pomiary`.`id_miejscowosc` WHERE `id_miesiac` = 7; ";
                        $query1 = mysqli_query($conn, $sql1);
                        while($line = mysqli_fetch_assoc($query1)){
                            echo "<tr><td>{$line['nazwa']}</td><td>{$line['kraj']}</td><td>{$line['temperatura']}</td>";
                            if($line['temperatura'] > 30){
                                echo "<td><img src='slonce.png' alt='slonce'></td>";
                            }else if($line['temperatura'] < 26){
                                echo "<td><img src='deszcz.png' alt='deszcz'></td>";
                            }else{
                                echo "<td><img src='chmury.png' alt='chmury'></td>";
                            }
                            echo "</tr>";
                        }
                    ?>
                </tbody>
            </table>
        </section>
        <section id="sekcjaPrawa">
            <h2>Średnie temperatury w roku</h2>
            <a href="index.php?id_miesiac=1">Styczeń</a>
            <a href="index.php?id_miesiac=2">Luty</a>
            <a href="index.php?id_miesiac=3">Marzec</a>
            <a href="index.php?id_miesiac=4">Kwiecień</a>
            <a href="index.php?id_miesiac=5">Maj</a>
            <a href="index.php?id_miesiac=6">Czerwiec</a>
            <a href="index.php?id_miesiac=7">Lipiec</a>
            <a href="index.php?id_miesiac=8">Sierpień</a>
            <a href="index.php?id_miesiac=9">Wrzesień</a>
            <a href="index.php?id_miesiac=10">Październik</a>
            <a href="index.php?id_miesiac=11">Listopad</a>
            <a href="index.php?id_miesiac=12">Grudzień</a>
            <p>Średnia temperatura dla wybranego miesiąca wynosi</p>
            <?php
                if(isset($_GET['id_miesiac'])){
                    $miesiac = $_GET['id_miesiac'];
                    $sql2 = "SELECT ROUND(AVG(`temperatura`), 2) FROM `pomiary` WHERE `id_miesiac` = {$miesiac};";
                    $query2 = mysqli_query($conn, $sql2);
                    while($line = mysqli_fetch_row($query2)){
                        echo "<h3>{$line[0]} stopni</h3>";
                    }
                }
                
            ?>
        </section>
    </main>
    <footer><p>Numer zdającego: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important;">MateuszAM</a></p></footer>
</body>
</html>
<?php
    mysqli_close($conn);
?>