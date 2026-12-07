<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sprzedaż antyków</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Najlepsze antyki w mieście</h1>
    </header>
    <main>
        <section>
            <h2>- Sofy -</h2>
            <!-- skrypt 1a -->
            <?php
                $conn = mysqli_connect('localhost', 'root', '', 'antyki');
                $sql1 = "SELECT `idMeble`, `nazwa`, `plik`, `styl`, `cena`, `opis` FROM `meble` WHERE `kategoria` = 1;";
                $query1 = mysqli_query($conn, $sql1);
                while($line = mysqli_fetch_assoc($query1)){
                    echo "<div class='mebel'>
                        <div class='obraz'>
                            <img src='sofy/{$line['plik']}' alt='mebel'></div>
                        <div>
                            <h3>{$line['nazwa']}</h3>
                            <h4>styl {$line['styl']}</h4>
                            <h3>CENA {$line['cena']} zł</h3>
                            <form method='post'>
                                <button name='kup' value='{$line['idMeble']}'>KUP</button>
                            </form>
                        </div>
                        <div class='opis'>{$line['opis']}</div>
                    </div>";
                }
            ?>
            <h2>- Fotele -</h2>
            <!-- skrypt 1b -->
            <?php
                $sql2 = "SELECT `idMeble`, `nazwa`, `plik`, `styl`, `cena`, `opis` FROM `meble` WHERE `kategoria` = 2;";
                $query2 = mysqli_query($conn, $sql2);
                while($line = mysqli_fetch_assoc($query2)){
                    echo "<div class='mebel'>
                        <div class='obraz'>
                            <img src='fotele/{$line['plik']}' alt='mebel'></div>
                        <div>
                            <h3>{$line['nazwa']}</h3>
                            <h4>styl {$line['styl']}</h4>
                            <h3>CENA {$line['cena']} zł</h3>
                            <form method='post'>
                                <button name='kup' value='{$line['idMeble']}'>KUP</button>
                            </form>
                        </div>
                        <div class='opis'>{$line['opis']}</div>
                    </div>";
                }
            ?>
            <h2>- Komody -</h2>
            <!-- skrypt 1c -->
            <?php
                $sql3 = "SELECT `idMeble`, `nazwa`, `plik`, `styl`, `cena`, `opis` FROM `meble` WHERE `kategoria` = 3;";
                $query3 = mysqli_query($conn, $sql3);
                while($line = mysqli_fetch_assoc($query3)){
                    echo "<div class='mebel'>
                        <div class='obraz'>
                            <img src='komody/{$line['plik']}' alt='mebel'></div>
                        <div>
                            <h3>{$line['nazwa']}</h3>
                            <h4>styl {$line['styl']}</h4>
                            <h3>CENA {$line['cena']} zł</h3>
                            <form method='post'>
                                <button name='kup' value='{$line['idMeble']}'>KUP</button>
                            </form>
                        </div>
                        <div class='opis'>{$line['opis']}</div>
                    </div>";
                }
            ?>
            <!-- skrypt 2 -->
            <?php
            if(isset($_POST['kup'])){
                $sql4 = "INSERT INTO `zakupy`(`idKlienci`, `idMeble`, `sztuk`) VALUES (1,{$_POST['kup']},1);";
                $query4 = mysqli_query($conn, $sql4);
            }
            ?>
        </section>
        <aside>
            <h2>Koszyk</h2>
            <p>Zalogowano: Anna Kowalska</p>
            <!-- skrypt 3 -->
            <?php
                $cena = 0;
                echo "<ol>";
                $sql5 = "SELECT `m`.`nazwa`, `m`.`cena` FROM `zakupy` z JOIN `meble` m ON `m`.`idMeble` = `z`.`idMeble` WHERE `z`.`idKlienci` = 1;";
                $query5 = mysqli_query($conn, $sql5);
                while($line = mysqli_fetch_assoc($query5)){
                    echo "<li>{$line['nazwa']}, cena: {$line['cena']}</li>";
                    $cena += $line['cena'];
                }
                echo "</ol>";
                echo "Koszt całkowity: {$cena}";
                mysqli_close($conn);
            ?>
        </aside>
    </main>
    <footer>
        <p>Stronę wykonał: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important;">MateuszAM</a></p>
    </footer>
</body>
</html>