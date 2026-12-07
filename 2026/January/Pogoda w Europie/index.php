<?php
    $polaczenie = mysqli_connect("localhost","root","","pogoda");
    if(!$polaczenie){
        die("Błąd połaczenia z bazą: ". mysqli_connect_error());
    }
    mysqli_query($polaczenie, "set names 'UTF8'");
     
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pogoda</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header id="naglowek1">
        <img src="slonce.png" alt="Słonecznie">
    </header>
    <header id="naglowek2">
        <h1>Pogoda w Europie</h1>
    </header>
    <main>
        <section id="sekcjalewa">
            <h2>Temperatury w lipcu</h2>
            <table>
                <tr>
                    <th>Miasto</th>
                    <th>Kraj</th>
                    <th>Temperatura</th>
                    <th>Pogoda</th>
                </tr>
                <?php
                    $zapytanie3 = "SELECT nazwa, kraj, temperatura FROM miejscowosc JOIN pomiary ON miejscowosc.id = pomiary.id_miejscowosc WHERE id_miesiac = 7;";
                    $wynik3 = mysqli_query($polaczenie, $zapytanie3);
                    while ($wiersz3 = mysqli_fetch_array($wynik3)) {
                        if($wiersz3[2] > 30 ) {
                            $obraz = "slonce.png";
                        }
                        else if($wiersz3[2] < 26) {
                            $obraz = "deszcz.png";
                        }
                        else {
                            $obraz = "chmury.png";
                        }
                        echo "<tr>";
                        echo "<td>{$wiersz3[0]}</td>";
                        echo "<td>{$wiersz3[1]}</td>";
                        echo "<td>{$wiersz3[2]}</td>";
                        echo "<td> <img src='$obraz' alt='pogoda'></td>";
                        echo "</tr>";
                    } 
               ?>
            </table>
        </section>
        <section id="sekcjaprawa">
            <h2>Średnie temperatury w roku</h2>
            <a href="index.php?id=1">Styczeń</a>
            <a href="index.php?id=2">Luty</a>
            <a href="index.php?id=3">Marzec</a>
            <a href="index.php?id=4">Kwiecień</a>
            <a href="index.php?id=5">Maj</a>
            <a href="index.php?id=6">Czerwiec</a>
            <a href="index.php?id=7">Lipiec</a>
            <a href="index.php?id=8">Sierpień</a>
            <a href="index.php?id=9">Wrzesień</a>
            <a href="index.php?id=10">Październik</a>
            <a href="index.php?id=11">Listopad</a>
            <a href="index.php?id=12">Grudzień</a>

            <p>Średnia temperatura dla wybranego miesiąca wynosi</p>
            <?php
                if(isset($_GET['id'])) {
                    $id = $_GET['id'];
                    $zapytanie1 = "SELECT ROUND(AVG(temperatura),2) FROM pomiary WHERE id_miesiac= {$id};";
                    $wynik1 = mysqli_query($polaczenie, $zapytanie1);
                    $wiersz1 = mysqli_fetch_array($wynik1);
                    echo "<h3>{$wiersz1[0]} stopni</h3>";
                }
            ?>
        </section>
    </main>
    <footer>
            <p>Numer zdającego: Mateusz Janik</p>
    </footer>
</body>
</html>
<?php
    $zamknieciePolaczenia = mysqli_close($polaczenie);
?>