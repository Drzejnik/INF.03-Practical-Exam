<?php
$polaczenie = mysqli_connect("localhost","root","","wodospady");
?>



</a>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wodospady</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h2>Łowcy wodospadów</h2>
    </header>
    <main>
        <aside>
            <?php
                $zapytanie1 = "SELECT nazwa, idKontynent FROM kontynenty;";
                $wynik = mysqli_query($polaczenie, $zapytanie1);
                while ($wiersz = mysqli_fetch_array($wynik)) {
                    $idKon = $wiersz[2];
                    echo "<a href='index.php?lang=pl&param1=$idKon'>$wiersz[0]</a>";
                }

            ?>
             
        </aside>
        <section>
            <table>
                <tr>
                    <th>Identyfikator:</th>
                    <th>Państwo</th>
                    <th>Nazwa wodospadu</th>
                    <th>Wysokość</th>
                </tr>
                <!-- skrypt 2 -->
            </table>
            <h4>Wpisz osiągnięcie do bazy</h4>
            <form action="index.php" method="post">
                <label for="id_wodospadu">identyfikator wodospadu</label>
                <input type="number" name="id_wodospadu" id="id_wodospadu">
                <label for="turysta">turysta</label>
                <select name="turysta" id="turysta">
                    <!-- skrypt 3  -->
                </select>
                <button type="submit">Wpisz</button>
            </form>
        </section>
        </main>
        <article>
            <h3>Wodospady w Polsce</h3>
            <img src="kamienczyk.jpg" alt="wodospad">
            <img src="siklawica.jpg" alt="wodospad">
            <img src="siklawa.jpg" alt="wodospad">
            <img src="wilczki.jpg" alt="wodospad">
        </article>
        <footer>Autor: Mateusz Janik 5F1</footer>
</body>
</html>
<?php
$koniec = mysqli_close($polaczenie);
?>