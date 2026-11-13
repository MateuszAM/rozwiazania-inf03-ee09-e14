<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zaloguj się</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Portal laboratorium</h1>
    </header>
    <main id="stronaLogin">
        <h2>Zaloguj się do systemu</h2>
        <form method="POST">
            <label for="login">Login:</label>
            <input type="text" name="login" id="login"><br>
            <label for="haslo">Hasło:</label>
            <input type="password" name="haslo" id="haslo"><br>
            <button type="submit" id="zaloguj" name="zaloguj">Zaloguj</button>
        </form>
        <!-- skrypt 1 -->
        <?php
            session_start();
            if(isset($_POST['zaloguj'])){
                $login = $_POST['login'];
                $haslo = $_POST['haslo'];
                if($login == 'admin' && $haslo == 'TajneHaslo321*'){
                    $_SESSION['nazwaUzytkownika'] = $login;
                    header("Location: wyniki.php");
                    exit;
                }
            }
        ?>
    </main>
    <footer>
        <p>Wykonał: <a href="https://github.com/MateuszAM" target="_blank" style="font-size: unset; color: unset; margin: unset;text-decoration: none !important;">MateuszAM</a></p>
    </footer>
</body>
</html>