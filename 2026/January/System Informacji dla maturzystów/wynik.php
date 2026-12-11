<?php
    $polaczenie = mysqli_connect("localhost","root","","matura");
    mysqli_query($polaczenie, "set names 'UTF8'");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matura</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>System informacji dla maturzystów</h1>
    </header>
    <aside>
        <img src="ma.jpg" alt="Matura">
        <br>
        <img src="tu.jpg" alt="Matura">
        <br>
        <img src="ra.jpg" alt="Matura">
    </aside>
    <section id="sekcjaPierwsza">
        <?php
            $imie = $_GET['imie'];
            $nazwisko = $_GET['nazwisko'];
            $id = $_GET['id'];
            
            echo "<h2>$imie $nazwisko</h2>";

            $zapytanie5 = "SELECT rok, sesja, przedmiot, punkty FROM arkusz JOIN wynik USING(symbol) WHERE maturzysta_id = $id;";
            $wynik5 = mysqli_query($polaczenie, $zapytanie5);
            while($wiersz5 = mysqli_fetch_array($wynik5)) {
                echo "<h3>$wiersz5[0] $wiersz5[1]</h3>";
                echo "<p>$wiersz5[2]: $wiersz5[3]</p>";
            }
        ?>
    </section>
    <section id="sekcjaDruga">
        <div class="blokNaglowkow">
            <h4>Przedmioty</h4>
            <?php
                $zapytanie2 = "SELECT DISTINCT przedmiot FROM arkusz;";
                $wynik2 = mysqli_query($polaczenie, $zapytanie2);
                while($wiersz2 = mysqli_fetch_array($wynik2)) {
                    echo "$wiersz2[0] ";
                }
            ?>
        </div>
        <div class="blokNaglowkow">
            <h4>Lata</h4>
            <?php
                $zapytanie3 = "SELECT MIN(rok), MAX(rok) FROM arkusz;";
                $wynik3 = mysqli_query($polaczenie, $zapytanie3);
                while($wiersz3 = mysqli_fetch_array($wynik3)) {
                    echo "$wiersz3[0] - $wiersz3[1]";
                }
            ?>
        </div>
        <div class="blokNaglowkow">
            <h4>Najlepszy wynik</h4>
            <?php
                $zapytanie4 = "SELECT maturzysta.id, AVG(punkty) AS 'Wynik' FROM maturzysta JOIN wynik ON maturzysta.id = wynik.maturzysta_id GROUP BY maturzysta.id
	            ORDER BY AVG(punkty) DESC LIMIT 1;";
                $wynik4 = mysqli_query($polaczenie, $zapytanie4);
                while($wiersz4 = mysqli_fetch_array($wynik4)) {
                    echo "$wiersz4[1]%";
                }
            
            ?>
        </div>
        <div class="blokNaglowkow">
            <h4>Najgorszy wynik</h4>
            <?php
                $zapytanie5 = "SELECT maturzysta.id, AVG(punkty) AS 'Wynik' FROM maturzysta JOIN wynik ON maturzysta.id = wynik.maturzysta_id GROUP BY maturzysta.id
	            ORDER BY AVG(punkty) ASC LIMIT 1;";
                $wynik5 = mysqli_query($polaczenie, $zapytanie5);
                while($wiersz5 = mysqli_fetch_array($wynik5)) {
                    echo "$wiersz5[1]%";
                }
            ?>
        </div>
    </section>
    <footer>
        <p>Stronę wykonał: Mateusz Janik 5F</p>
    </footer>
</body>
</html>

<?php
    $koniecPolaczenia = mysqli_close($polaczenie);
?>