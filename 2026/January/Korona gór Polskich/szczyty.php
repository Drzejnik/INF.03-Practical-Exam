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
            if(isset($_GET['id'])) {
                $id = $_GET['id'];
                $zapytanie3 = "SELECT plik, nazwa, wysokosc, pasmo, opis.opis FROM szczyty JOIN opis ON szczyty.id = opis.szczyty_id WHERE szczyty.id = $id;";
                $wynik3 = mysqli_query($polaczenie, $zapytanie3);
                $wiersz3 = mysqli_fetch_array($wynik3);
                echo "<img src='$wiersz3[0]' alt='szczyt'>";
                echo "<h2>$wiersz3[1]</h2>";
                echo "<h3>wysokość: $wiersz3[2] metrów n.p.m</h3>";
                echo "<h3>pasmo górskie: $wiersz3[3]</h3>";
                echo "<p>$wiersz3[4]</p>";

            }
            else {
                $zapytanie3 = "SELECT plik, nazwa, wysokosc, pasmo, opis.opis FROM szczyty JOIN opis ON szczyty.id = opis.szczyty_id WHERE szczyty.id = 1;";
                $wynik3 = mysqli_query($polaczenie, $zapytanie3);
                $wiersz3 = mysqli_fetch_array($wynik3);
                echo "<img src='$wiersz3[0]' alt='szczyt'>";
                echo "<h2>$wiersz3[1]</h2>";
                echo "<h3>wysokość: $wiersz3[2] metrów n.p.m</h3>";
                echo "<h3>pasmo górskie: $wiersz3[3]</h3>";
                echo "<p>$wiersz3[4]</p>";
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
        <h3>&copy;  Wykonane przez: Mateusz</h3>
    </footer>
</body>
</html>
<?php
 $koniec = mysqli_close($polaczenie);

?>