<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hurtownia szkolna</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Hurtownia z najlepszymi cenami</h1>
    </header>
    <main>
        <section id="lewy">
            <h2>Nasze ceny</h2>
            <table>
                <tbody>
                    <!-- skrypt 1 -->
                    <?php
                        $conn = mysqli_connect('localhost', 'root', '', 'sklep');
                        $sql1 = "SELECT `nazwa`, `cena` FROM `towary` LIMIT 4;";
                        $query1 = mysqli_query($conn, $sql1);
                        while($line = mysqli_fetch_assoc($query1)){
                            echo "<tr><td>{$line['nazwa']}</td><td>{$line['cena']}</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </section>
        <section id="srodkowy">
            <h2>Koszt zakupów</h2>
            <form method="post">
                <label for="towar">wybierz artykuł: </label>
                <select name="towar" id="towar">
                    <option value="Zeszyt 60 kartek">Zeszyt 60 kartek</option>
                    <option value="Zeszyt 32 kartki">Zeszyt 32 kartki</option>
                    <option value="Cyrkiel">Cyrkiel</option>
                    <option value="Linijka 30 cm">Linijka 30 cm</option>
                </select><br>
                <label for="liczbaSztuk">liczba sztuk: </label>
                <input type="number" name="liczbaSztuk" id="liczbaSztuk"><br>
                <button type="submit" name="submit">OBLICZ</button>
            </form>
            <p id="wynik">
                <!-- skrypt 2 -->
                <?php
                    if(isset($_POST['submit'])){
                        $nazwaTowaru = $_POST['towar'];
                        $liczbaSztuk = $_POST['liczbaSztuk'];
                        $sql2 = "SELECT `cena` FROM `towary` WHERE `nazwa` = '$nazwaTowaru';";
                        $query2 = mysqli_query($conn, $sql2);
                        while($line = mysqli_fetch_assoc($query2)){
                            echo "Wartość zakupów: ".$line['cena']*$liczbaSztuk;
                        }
                    }
                    mysqli_close($conn);
                ?>
            </p>
           
        </section>
        <section id="prawy">
            <h2>Kontakt</h2>
            <img src="zakupy.png" alt="hurtownia">
            <p>e-mail: <a href="mailto:hurt@poczta2.pl">hurt@poczta2.pl</a></p>
        </section>
    </main>
    <footer>
        <h4>Witrynę wykonał: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important; padding: 0 !important;">MateuszAM</a></h4>
    </footer>
</body>
</html>