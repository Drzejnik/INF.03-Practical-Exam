<?php
$polaczenie = mysqli_connect("localhost","root","","antyki");
// if($polaczenie) {
//     print '<h1>dziala</h1>';
// } else {
//     print '<h1> nie dziala</h1>';
// }
// polaczenie dziala +
//                         echo '<pre>';
//                         print_r($wiersz);
//                         echo '</pre>';
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sprzedaż antyków</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Najlepsze antyki w mieście</h1>
    </header>
    <main>
        <section>
            <h2>- Sofy -</h2>
            <!-- skrypt 1a -->
                <?php
                    $zapytanie = "SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE kategoria = 1;";
                    $wynik = mysqli_query($polaczenie, $zapytanie);
                    while($wiersz = mysqli_fetch_array($wynik)) {
                        echo "<div class='mebel'>";
                        echo "<div class='obraz'>";
                        echo "<img src='sofy/$wiersz[2]' alt='mebel'>";
                        echo "</div>";
                        echo "<div class='informacji'>";
                        echo "<h3>$wiersz[1]</h3>";
                        echo "<h4>styl $wiersz[3]</h4>";
                        echo "<h3>CENA: $wiersz[4] zł</h3>";
                        echo "<form action='index.php' method='post'>
                                <button type='submit' name='przycisk' value='$wiersz[0]'>KUP</button>
                             </form>";
                        echo "</div>";
                        echo "<div class='opis'>";
                        echo $wiersz[5];
                        echo "</div>";
                        echo "</div>";
                    }
                ?>
             <h2>- Fotele -</h2>
                <?php
                    $zapytanie = "SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE kategoria = 2";
                    $wynik = mysqli_query($polaczenie, $zapytanie);
                        while($wiersz = mysqli_fetch_array($wynik)) {
                        echo "<div class='mebel'>";
                        echo "<div class='obraz'>";
                        echo "<img src='fotele/$wiersz[2]' alt='mebel'>";
                        echo "</div>";
                        echo "<div class='informacji'>";
                        echo "<h3>$wiersz[1]</h3>";
                        echo "<h4>styl $wiersz[3]</h4>";
                        echo "<h3>CENA: $wiersz[4] zł</h3>";
                        echo "<form action='index.php' method='post'>
                                <button type='submit' name='przycisk' value='$wiersz[0]'>KUP</button>
                             </form>";
                        echo "</div>";
                        echo "<div class='opis'>";
                        echo $wiersz[5];
                        echo "</div>";
                        echo "</div>";
                    }

                ?>
              <h2>- Komody -</h2>
                <?php 
                    $zapytanie = "SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE kategoria = 3";
                    $wynik = mysqli_query($polaczenie, $zapytanie); 
                                        while($wiersz = mysqli_fetch_array($wynik)) {
                        echo "<div class='mebel'>";
                        echo "<div class='obraz'>";
                        echo "<img src='komody/$wiersz[2]' alt='mebel'>";
                        echo "</div>";
                        echo "<div class='informacji'>";
                        echo "<h3>$wiersz[1]</h3>";
                        echo "<h4>styl $wiersz[3]</h4>";
                        echo "<h3>CENA: $wiersz[4] zł</h3>";
                        echo "<form action='index.php' method='post'>
                                <button type='submit' name='przycisk' value='$wiersz[0]'>KUP</button>
                             </form>";
                        echo "</div>";
                        echo "<div class='opis'>";
                        echo $wiersz[5];
                        echo "</div>";
                        echo "</div>";
                    }  
                    
                    if(isset($_POST['przycisk'])) {
                        $wartosc = $_POST['przycisk'];
                        $zapytanie = "INSERT INTO `zakupy`(`idKlienci`, `idMeble`, `sztuk`) VALUES (1,$wartosc,1);";
                        mysqli_query($polaczenie, $zapytanie);

                    }
                ?>

        </section>
        <aside>
            <h2>koszyk</h2>
            <p>Zalogowano: Anna Kowalska</p>
            <?php 
             $zapytanie = "SELECT meble.nazwa, meble.cena FROM meble 
                JOIN zakupy USING(idMeble) 
                JOIN klienci ON zakupy.idKlienci=klienci.idKlienci
                WHERE klienci.idKlienci=1;";
             $wynik = mysqli_query($polaczenie, $zapytanie);
             $koszt = 0;
             echo "<ol>";
             while ($wiersz = mysqli_fetch_array($wynik)) {
                echo "<li>$wiersz[0], cena: $wiersz[1]</li>";
                $koszt += $wiersz[1];
             }
             echo "</ol>";
             
             echo "Koszt całkowity: $koszt";
            ?>
        </aside>
    </main>
    <footer><p>Stronę wykonał: Mateusz Janik 5F1</p></footer>
</body>
</html>
<?php
$koniec = mysqli_close($polaczenie);

// if ($koniec) {
//     echo '1';
// } else {
//     print '0';
// }
// poalczenie zamkniete +
?>
