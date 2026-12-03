<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZGŁOSZENIA</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Zgłoszenia wydarzeń</h1>
    </header>
    <main>
        <section id="sekcjaLewa">
            <h2>Personel</h2>
            <form method="post">
                <input type="radio" name="status" value="policjant" id="Policjant" checked>
                <label for="Policjant">Policjant</label>
                <input type="radio" name="status" value="ratownik" id="Ratownik">
                <label for="Ratownik">Ratownik</label>
                <button type="submit" name="submitPersonel">Pokaż</button>
            </form>
            <?php
                $polaczenie = mysqli_connect('localhost', 'root', '', 'zgloszenia');
                if (isset($_POST['submitPersonel'])) {
                    $status = $_POST['status'];
                } else {
                    $status = 'policjant';
                }
                echo "<h3>Wybrano opcję: $status</h3>";
            ?>
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Imię</th>
                        <th>Nazwisko</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- skrypt 1 -->
                    <?php
                        $zapytaniePersonel = "SELECT `id`, `imie`, `nazwisko` FROM `personel` WHERE `status` = '$status';";
                        $wynikPersonel = mysqli_query($polaczenie, $zapytaniePersonel);
                        while ($wiersz = mysqli_fetch_assoc($wynikPersonel)) {
                            echo "<tr><td>{$wiersz['id']}</td><td>{$wiersz['imie']}</td><td>{$wiersz['nazwisko']}</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </section>
        <section id="sekcjaPrawa">
            <h2>Nowe zgłoszenie</h2>
            <!-- skrypt 3 -->
            <?php
                if (isset($_POST['submitZgloszenie']) && !empty($_POST['idOsoby'])) {
                    $idOsoby = (int)$_POST['idOsoby'];
                    $zapytanieDodaj = "INSERT INTO `rejestr` (`data`, `id_personel`, `id_pojazd`) VALUES (CURDATE(), $idOsoby, 14);";
                    mysqli_query($polaczenie, $zapytanieDodaj);
                }
            ?>
            <ol>
                <!-- skrypt 2 -->
                <?php
                    $zapytanieLista = "SELECT `id`, `nazwisko` FROM `personel` WHERE `id` NOT IN (SELECT `id_personel` FROM `rejestr`);";
                    $wynikLista = mysqli_query($polaczenie, $zapytanieLista);
                    while ($wiersz = mysqli_fetch_assoc($wynikLista)) {
                        echo "<li>{$wiersz['id']} {$wiersz['nazwisko']}</li>";
                    }
                    mysqli_close($polaczenie);
                ?>
            </ol>
            <form method="post">
                <label for="idOsoby">Wybierz id osoby z listy: </label>
                <input type="number" name="idOsoby" id="idOsoby">
                <button type="submit" name="submitZgloszenie">Dodaj zgłoszenie</button>
            </form>
        </section>
    </main>
    <footer>
        <p>Stronę wykonał: <a href="https://github.com/MateuszAM" target="_blank">MateuszAM</a></p>
    </footer>
</body>
</html>