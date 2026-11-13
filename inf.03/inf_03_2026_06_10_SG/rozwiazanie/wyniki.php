<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Przeglądaj wyniki</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Portal laboratorium</h1>
        <p>
            <!-- skrypt 2 -->
            <?php
                session_start();
                if(!$_SESSION['nazwaUzytkownika']){
                    header("Location: login.php");
                    exit;
                }
                echo "Witaj, <strong>{$_SESSION['nazwaUzytkownika']}</strong>";
            ?>
        </p>
        <p>
            <a href="wyloguj.php">Wyloguj</a>
        </p>
    </header>
    <main>
        <h2>Wyniki pacjentów</h2>
        <div id="blokTabela">
            <table>
                <tr>
                    <th>Imię pacjenta</th>
                    <th>Nazwisko pacjenta</th>
                    <th>PESEL</th>
                    <th>Data zlecenia</th>
                    <th>Data wykonania</th>
                    <th>Wynik</th>
                </tr>
                <!-- skrypt 3 -->
                <?php
                    $conn = mysqli_connect('localhost', 'root', '', 'laboratorium');
                    $sql = "SELECT `p`.`imie`, `p`.`nazwisko`, `p`.`pesel`, `z`.`data`, `w`.`data`, `w`.`plik` FROM `pacjent` p LEFT JOIN `zlecenie` z ON `z`.`idPacjenta` = `p`.`id` LEFT JOIN `wynik` w ON `w`.`idZlecenia` = `z`.`id`; ";
                    $query = mysqli_query($conn, $sql);
                    while($line=mysqli_fetch_row($query)){
                        echo "<tr><td>{$line[0]}</td><td>{$line[1]}</td><td>{$line[2]}</td><td>{$line[3]}</td><td>{$line[4]}</td>";
                        if($line[5] != Null){
                            echo "<td><a href='{$line[5]}' target='_blank'>{$line[5]}</a></td>";
                        }else{
                            echo "<td></td>";
                        }
                        echo "</tr>";
                    }
                    mysqli_close($conn);
                ?>
            </table>
        </div>
    </main>
    <footer>
        <p>Wykonał: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important;">MateuszAM</a></p>
    </footer>
</body>
</html>