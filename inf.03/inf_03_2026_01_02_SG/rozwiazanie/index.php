<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zdrowy bazarek</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Zdrowy bazarek</h1>
    </header>
    <nav>
        <!-- skrypt 1 -->
        <?php
            $conn = mysqli_connect('localhost', 'root', '', 'bazar');
            $sql1 = "SELECT `nazwa`,`plik` FROM `towar` LIMIT 10;";
            $query1 = mysqli_query($conn, $sql1);
            while($line = mysqli_fetch_assoc($query1)){
                echo "<img src='{$line['plik']}' alt='{$line['nazwa']}'>";
            }
        ?>
    </nav>
    <main>
        <aside>
            <img src="market.png" alt="bazarek">
        </aside>
        <section>
            <p>Wybierz owoc lub warzywo i podaj jego wagę:</p>
            <form method="post">
                <select name="warzywo">
                    <!-- skrypt 2 -->
                    <?php
                        $sql2 = "SELECT `id`, `nazwa` FROM `towar`;";
                        $query2 = mysqli_query($conn, $sql2);
                        while($line = mysqli_fetch_assoc($query2)){
                            echo "<option value='{$line['id']}'>{$line['nazwa']}</option>";
                        }
                    ?>
                </select>
                <input type="number" step="1" min="1" name="liczbaOwocow">
                <button type="submit" name="submit">Zamów</button>
            </form>
            <p>
                <!-- skrpyt 3 -->
                <?php
                    if(isset($_POST['submit'])){
                        $warzywo = $_POST['warzywo'];
                        $liczbaOwocow = $_POST['liczbaOwocow'];
                        $sql3 = "SELECT `rodzaj`, `nazwa`, `cena` FROM `towar` WHERE `id`=$warzywo;";
                        $query3 = mysqli_query($conn, $sql3);
                        while($line = mysqli_fetch_assoc($query3)){
                            $wartosc = $line["cena"] * $liczbaOwocow;
                            echo "{$line['rodzaj']} {$line['nazwa']}  wartość: $wartosc zł";
                            mysqli_query($conn, "INSERT INTO `zamowienie`(`id_towar`, `id_sklep`, `liczba_kg`) VALUES ($warzywo,'2', $liczbaOwocow);");
                        }
                    }
                    mysqli_close($conn);
                ?>
            </p>
        </section>
    </main>
    <footer>
        <p>Stronę opracował: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important;">MateuszAM</a></p>
    </footer>
</body>
</html>