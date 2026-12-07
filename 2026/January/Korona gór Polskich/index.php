<?php
  $polaczenie = mysqli_connect("localhost","root","","korona");
    mysqli_query($polaczenie, "set names 'UTF8'");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Korona gór polskich</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header class="naglowek1">
        <img src="logo.png" alt="Logo">
    </header>
    <header class="naglowek2">
        <h1>Korona Gór Polskich</h1>
    </header>
    <main>
        <?php
            $zapytanie1 = "SELECT id, nazwa FROM szczyty ORDER BY wysokosc DESC;";
            $wynik1 = mysqli_query($polaczenie, $zapytanie1);
            while($wiersz1 = mysqli_fetch_array($wynik1)) {
                echo "<span><a href='szczyty.php?id=$wiersz1[0]'>$wiersz1[1]</a></span>";
            }
        ?>
    </main>
    <section>
        <?php
            $zapytanie2 = "SELECT plik, nazwa FROM szczyty LIMIT 10;";
            $wynik2 = mysqli_query($polaczenie, $zapytanie2);
            while($wiersz2 = mysqli_fetch_array($wynik2)) {
                echo "<img src='$wiersz2[0]' alt='$wiersz2[1]' class='miniatury'>";
            }
        ?>
    </section>
    <footer class="stopka1">
        <h3>Kontakt</h3>
        <ul>
            <li>Zadzwoń do nas: 111 222 333</li>
            <li><a href="mailto:korona@gory.pl">Napisz do nas</a></li>
        </ul>
    </footer>
    <footer class="stopka2">
        <h3>&copy;  Wykonane przez: Mateusz Janik</h3>
    </footer>
</body>
</html>
<?php
 $koniec = mysqli_close($polaczenie);

?>
<a href=""></a>