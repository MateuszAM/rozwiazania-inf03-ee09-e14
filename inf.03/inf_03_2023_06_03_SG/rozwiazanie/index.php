<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sklep dla uczniów</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Dzisiejsze promocje naszego sklepu</h1>
    </header>
    <main>
        <section id="lewy">
            <h2>Taniej o 30%</h2>
            <ol>
                <!-- skrypt 1 -->
                <?php
                    $conn = mysqli_connect('localhost', 'root', '', 'sklep');
                    $sql1 = "SELECT `nazwa` FROM `towary` WHERE `promocja` = True;";
                    $query1 = mysqli_query($conn, $sql1);
                    while($line=mysqli_fetch_assoc($query1)){
                        echo "<li>{$line['nazwa']}</li>";
                    } 
                ?>
            </ol>
        </section>
        <section id="srodkowy">
            <h2>Sprawdź cenę</h2>
            <form method="post">
                <select name="towar">
                    <option value="Gumka do mazania">Gumka do mazania</option>
                    <option value="Cienkopis">Cienkopis</option>
                    <option value="Pisaki 60 szt.">Pisaki 60 szt.</option>
                    <option value="Markery 4 szt.">Markery 4 szt.</option>
                </select>
                <button type="submit" name="submit">SPRAWDŹ</button>
            </form>
            <div id="wynik">
                <!-- skrypt 2 -->
                <?php
                    if(isset($_POST['submit'])){
                        $towar = $_POST['towar'];
                        $sql2 = "SELECT `cena` FROM `towary` WHERE `nazwa` = '{$towar}';";
                        $query2 = mysqli_query($conn, $sql2);
                        while($line = mysqli_fetch_assoc($query2)){
                            echo "cena regularna: ".$line['cena']."<br>";
                            echo "cena w promocji 30%: ".$line['cena']*0.7;
                        }
                    }
                    mysqli_close($conn);
                ?>
                </div>
        </section>
        <section id="prawy">
            <h2>Kontakt</h2>
            <p>e-mail: <a href="mailto:bok@sklep.pl">bok@sklep.pl</a></p>
            <img src="promocja.png" alt="promocja">
        </section>
    </main>
    <footer>
        <h4>Autor strony: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important; padding: 0 !important;">MateuszAM</a></h4>
    </footer>
</body>
</html>