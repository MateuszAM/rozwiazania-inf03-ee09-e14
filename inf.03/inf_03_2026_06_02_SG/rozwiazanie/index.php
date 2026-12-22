<?php
    $conn = mysqli_connect('localhost', 'root', '', 'wodospady');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wodospady</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h2>Łowcy wodospadów</h2>
    </header>
    <main>
        <aside>
            <?php
                $sql1 = "SELECT `idKontynent`, `nazwa` FROM `kontynenty`";
                $query1 = mysqli_query($conn, $sql1);
                while($row = mysqli_fetch_row($query1)){
                    echo "<a href='index.php?idKontynent={$row[0]}'>{$row[1]}</a>";
                }
            ?>
        </aside>
        <section>
            <table>
                <thead>
                    <tr>
                        <th>Identyfikator</th>
                        <th>Państwo</th>
                        <th>Nazwa wodospadu</th>
                        <th>Wysokość</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $idKontynent = $_GET['idKontynent'] ?? 6;
                        $sql2 = "SELECT `idObiekt`, `panstwo`, `nazwa`, `wartoscCechy` FROM `obiekty` WHERE `idRodzaj` = 10 AND `idKontynent` = $idKontynent;";
                        $query2 = mysqli_query($conn, $sql2);
                        while($row = mysqli_fetch_row($query2)){
                            echo "<tr><td>$row[0]</td><td>$row[1]</td><td>$row[2]</td><td>$row[3]</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
            <h4>Wpisz osiągnięcie do bazy</h4>
            <form method="post">
                <label for="wodospad">identyfikator wodospadu</label>
                <input type="number" id="wodospad" name="wodospad">
                <label for="turysta">turysta</label>
                <select name="turysta" id="turysta">
                    <?php
                        $sql3 = "SELECT `idTurysta`, `nick` FROM `turysci`;";
                        $query3 = mysqli_query($conn, $sql3);
                        while($row = mysqli_fetch_row($query3)){
                            echo "<option value='{$row[0]}'>$row[1]</option>";
                        }
                    ?>
                </select>
                <button type="submit" name="submit">Wpisz</button>
            </form>
            <?php
                if(isset($_POST['submit'])){
                        $sql4 = "INSERT INTO `osiagniecia`(`idObiekt`, `idTurysta`) VALUES ({$_POST['wodospad']},{$_POST['turysta']});";
                        $query4 = mysqli_query($conn, $sql4);
                }
            ?>
        </section>
    </main>
    <article>
        <h3>Wodospady w Polsce</h3>
        <img src="kamienczyk.jpg" alt="wodospad">
        <img src="siklawica.jpg" alt="wodospad">
        <img src="siklawa.jpg" alt="wodospad">
        <img src="wilczki.jpg" alt="wodospad">
    </article>
    <footer>
        <p>Autor: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important; display: inline; background-color: unset;">MateuszAM</a></p>
    </footer>
</body>
</html>
<?php
    mysqli_close($conn);
?>