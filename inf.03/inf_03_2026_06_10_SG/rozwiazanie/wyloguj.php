<!-- skrypt 4 -->
<?php
    session_start();
    if($_SESSION['nazwaUzytkownika']){
        unset($_SESSION['nazwaUzytkownika']);
        session_destroy();
    }
    header("Location: login.php");
    exit;
?>