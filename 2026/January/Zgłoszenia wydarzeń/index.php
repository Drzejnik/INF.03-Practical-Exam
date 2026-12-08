<?php
    $polaczenie = mysqli_connect("localhost","root","","zgłoszenia");
    mysqli_query($polaczenie, "set names 'UTF8'");

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZGŁOSZENIA</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Zgłoszenia wydarzeń</h1>
    </header>
    <main>
        <section id="sekcjaLewa">
            <h2>Personel</h2>
            <form action="index.php" method="post">
                
                <input type="radio" name="personel" id="policjant" value="policjant" checked>
                <label for="policjant">Policjant</label>
                
                <input type="radio" name="personel" id="ratownik" value="ratownik">
                <label for="ratownik">Ratownik</label>
                
                <button name="pokaz">Pokaż</button>
            </form>
            <?php
                 if(isset($_POST['personel']) && isset($_POST['pokaz'])){
                        $zawod = $_POST['personel'];
                    }
                    else {
                        $zawod = "policjant";
                    }
                    echo "<h3>Wybrano opcję: {$zawod}</h3>";
            ?>
            <table>
                <tr>
                    <th>Id</th>
                    <th>Imię</th>
                    <th>Nazwisko</th>
                </tr>
                <?php
                    $zapytanie1 = "SELECT personel.id, imie, nazwisko FROM personel WHERE personel.status = '{$zawod}';";
                    $wynik1 = mysqli_query($polaczenie, $zapytanie1);
                    while($wiersz1 = mysqli_fetch_array($wynik1)) {
                        echo "<tr>";
                        echo "<td>{$wiersz1[0]}</td>";
                        echo "<td>{$wiersz1[1]}</td>";
                        echo "<td>{$wiersz1[2]}</td>";
                        echo "</tr>";
                    }
                ?>

            </table>
        </section>
        <section id="sekcjaPrawa">
            <h2>Nowe zgłoszenie</h2>
                <?php
                if(isset($_POST['zgłoszenie']) && !empty($_POST['numerId'])) {

                    $idFormularz = $_POST['numerId'];
                
                  $zapytanie4 = "INSERT INTO `rejestr`(`id_personel`, `id_pojazd`,`data`) VALUES ('$idFormularz','14',CURRENT_DATE());";
                  mysqli_query($polaczenie, $zapytanie4);
                }
            ?>
            <ol>
                <?php
                    $zapytanie3 = "SELECT personel.id, personel.nazwisko FROM personel LEFT JOIN rejestr ON personel.id = rejestr.id_personel WHERE rejestr.id_personel IS NULL;";
                    $wynik3 = mysqli_query($polaczenie, $zapytanie3);
                    while($wiersz3 = mysqli_fetch_array($wynik3)) {
                        echo "<li>$wiersz3[0] $wiersz3[1]</li>";
                    }
                ?>
            </ol>
            <form action="index.php" method="post">
                <label for="id">Wybierz id osoby z listy:</label>
                <input type="number" name="numerId" id="id">
                <button name="zgłoszenie">Dodaj zgłoszenie</button>
            </form>
        </section>
    </main>
    <footer>
        <p>Stronę wykonał: Mateusz Janik</p>
    </footer>
</body>
</html>
<?php
    $koniecPolaczenia = mysqli_close($polaczenie);
?>