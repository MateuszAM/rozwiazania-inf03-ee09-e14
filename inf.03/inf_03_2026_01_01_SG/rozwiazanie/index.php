<?php
    $conn = mysqli_connect('localhost', 'root', '', 'samochody');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfigurator samochodów</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Serwis konfiguracji samochodów</h1>
    </header>
    <nav>
        <h2>Samochody</h2>
        <h2>Konfigurator</h2>
        <h2>Kontakt</h2>
    </nav>
    <main>
        <section id="sekcjaLewa">
            <table>
                <tbody>
                    <?php
                        $sql1 = "SELECT `marka`, `model`, `cena`, `nazwa`, `doplata` FROM `pojazdy` INNER JOIN `kolory` ON `kolory`.`id` = `pojazdy`.`kolor` WHERE `model` = 'alfa';";
                        $query1 = mysqli_query($conn, $sql1);
                        while($line = mysqli_fetch_assoc($query1)){
                            $cena = $line['cena']+$line['doplata'];
                            echo "<tr><td>{$line['marka']}</td><td>{$line['model']}</td><td>{$line['nazwa']}</td><td>{$cena}</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </section>
        <section id="sekcjaSrodkowa">
            <table>
                <thead>
                    <tr>
                        <th colspan="2">Konfiguracja</th>
                        <th>Cena</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql2 = "SELECT `marka`, `model`, `cena` FROM `pojazdy` ORDER BY RAND() LIMIT 2;";
                        $query2 = mysqli_query($conn, $sql2);
                        $i = 1;

                        if ($query2) {
                            while ($line = mysqli_fetch_assoc($query2)) {
                                echo "<tr><td colspan='3'><img src='a{$i}.jpg' alt='Konfiguracja {$i}'></td></tr>";
                                echo "<tr><td>Marka</td><td>{$line['marka']}</td><td rowspan='2'>{$line['cena']}</td></tr>";
                                echo "<tr><td>Model</td><td>{$line['model']}</td></tr>";
                                $i++;
                            }
                        }
                    ?>
                </tbody>
            </table>
        </section>
        <section id="sekcjaPrawa">
            <h3>111 222 444</h3>
            <img src="a3.png" alt="Samochód">
        </section>
    </main>
    <footer>
        <p>Stronę wykonał: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important; padding: 0 !important;">MateuszAM</a></p>
    </footer>
</body>
</html>
<?php
    mysqli_close($conn);
?>