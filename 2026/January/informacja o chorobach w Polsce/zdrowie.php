<?php
    $polaczenie = mysqli_connect("localhost","root","","choroby");
    mysqli_query($polaczenie,"set names 'UTF8'");




?>



<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wykaz chorób</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Informacja o chorobach w Polsce</h1>
    </header>
    <nav>
        <a href="https://szpitale.pl/" target="_blank">Szpitale</a>
        <a href="https://www.przychodnie.pl/" target="_blank">Przychodnie</a>
        <a href="https://www.nfz.gov.pl/" target="_blank">NFZ</a>
    </nav>
    <main>
        <section id="sekcjaLewa">
            <h2>Choroby zakaźne</h2>
            <ol>
                <?php
                    $zapytanie1 = "SELECT choroby.nazwa FROM choroby WHERE zakazna = 'T' ORDER BY nazwa ASC;";
                    $wynik1 = mysqli_query($polaczenie, $zapytanie1);
                    while($wiersz1 = mysqli_fetch_array($wynik1)) {
                        echo "<li>{$wiersz1[0]}</li>";
                    }
                ?>
            </ol>
        </section>
        <section id="sekcjaPrawa">
            <h2>Objawy chorób</h2>
            <form action="zdrowie.php" method="post">
                <select name="chorobyOpcje" id="chorobyOpcje">
                    <?php
                        $zapytanie2 = "SELECT id, choroby.nazwa FROM choroby;";
                        $wynik2 = mysqli_query($polaczenie, $zapytanie2);
                        while($wiersz2 = mysqli_fetch_array($wynik2)) {
                            echo "<option value='{$wiersz2[0]}'>{$wiersz2[1]}</option>";
                        }
                    ?>
                </select>
                <button name="przyciskSprawdz">Sprawdź</button>
            </form>
            <section id="skrypt">
                <?php
                    if(isset($_POST['przyciskSprawdz']) && isset($_POST['chorobyOpcje'])) {
                        $id = $_POST['chorobyOpcje'];
                        $zapytanie3= "SELECT objawy.nazwa FROM objawy JOIN choroby_objawy ON objawy.id = choroby_objawy.id_objawy WHERE  id_choroby = $id;";
                        $wynik3 = mysqli_query($polaczenie, $zapytanie3);
                        while ($wiersz3 = mysqli_fetch_array($wynik3)) {
                            echo "<span> {$wiersz3[0]} </span>";
                        }
                    }
                
                
                ?>
            </section>
        </section>
    </main>
    <footer>
        <p>Stronę opracował: Mateusz Janik</p>
    </footer>
    <img src="zdrowia.png" alt="Życzymy zdrowia!">
</body>
</html>
<?php
    $koniecPolaczenia = mysqli_close($polaczenie);
?>