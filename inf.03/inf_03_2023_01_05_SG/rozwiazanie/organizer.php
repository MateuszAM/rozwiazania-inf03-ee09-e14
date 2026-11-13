<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sierpniowy kalendarz</title>
    <link rel="stylesheet" href="styl5.css">
</head>
<body>
    <header>
        <h1>Organizer: SIERPIEŃ</h1>
    </header>
    <header>
        <form method="post">
            <label for="wydarzenieWejscie">Zapisz wydarzenie: </label>
            <input type="text" id="wydarzenieWejscie" name="wydarzenieWejscie">
            <button type="submit" name="submit">OK</button>
        </form>
        <?php
            $conn = mysqli_connect('localhost', 'root', '', 'kalendarz');
            if(isset($_POST['submit'])){
                $wydarzenieWejscie = $_POST['wydarzenieWejscie'];
                $sql1 = "UPDATE `zadania` SET `wpis`='$wydarzenieWejscie' WHERE `dataZadania` = '2020-08-09';";
                mysqli_query($conn, $sql1);
            }
        ?>
    </header>
    <header>
        <img src="logo2.png" alt="sierpień">
    </header>
    <main>
        <!-- skrypt 1 -->
        <?php
            $sql2 = "SELECT `dataZadania`, `wpis` FROM `zadania` WHERE `miesiac` = 'sierpien';";
            $query2 = mysqli_query($conn, $sql2);
            while($line = mysqli_fetch_array($query2)){
                echo "<section class='kalendarz'><h5>$line[dataZadania]</h5><p>$line[wpis]</p></section>";
            }
            mysqli_close($conn);
        ?>
    </main>
    <footer>
        <p>Stronę wykonał: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important; padding: 0 !important;">MateuszAM</a></p>
    </footer>
</body>
</html>