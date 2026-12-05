<?php
    $polaczenie = mysqli_connect("localhost","root","","przepisy");
    mysqli_query($polaczenie, "set names 'UTF8'");
    if(isset($_GET['id'])) {
        $ID = $_GET['id'];
    } 
    else {
        $ID = 7;
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog kulinarny</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <aside>
        <a href="przepisy.php?id=1">Sernik</a>
        <br>
        <a href="przepisy.php?id=2">Sałatka</a>
        <br>
        <a href="przepisy.php?id=3">Pankejki</a>
        <br>
        <a href="przepisy.php?id=4">Nugetsy</a>
        <br>
        <a href="przepisy.php?id=5">Łosoś</a>
        <br>
        <a href="przepisy.php?id=6">Kociołek</a>
        <br>
        <a href="przepisy.php?id=7">Jagnięcina</a>
        <br>
        <a href="przepisy.php?id=8">Hamburgery</a>
        <br>
        <a href="przepisy.php?id=9">Eklerki</a>
        <br>
        <a href="przepisy.php?id=10">Churros</a>
        <br>
        <p>Autor: Mateusz Janik</p>
    </aside>
    <main>
        <h1>
            <?php
                $zapytanie2 = "SELECT nazwa, rodzaj FROM potrawy JOIN rodzaje USING(idRodzaje) WHERE idPotrawy = $ID;";
                $wynik = mysqli_query($polaczenie, $zapytanie2);
                $wiersz = mysqli_fetch_array($wynik);
                echo $wiersz[1];
            ?>
        </h1>
         <?php
            $zapytanie1 = "SELECT nazwa, trudnosc, kalorie FROM potrawy WHERE idPotrawy = $ID;";
            $wynik = mysqli_query($polaczenie, $zapytanie1);
            while ($wiersz = mysqli_fetch_array($wynik)) {
                echo "<h2>$wiersz[0]</h2>";
                if($wiersz[1] == 1){
                    $trudnosc = "łatwe";
                } 
                else if ($wiersz[1] == 2) {
                    $trudnosc = "średnie";
                }
                else if ($wiersz[1] == 3) {
                    $trudnosc = "trudne";
                }
                echo "<p>Trudność: $trudnosc, Kalorie: $wiersz[2]</p>";
            }
         ?>
         <img src="separator.png" alt="przepis">
         <p>Alergeny:
            <?php
                $zapytanie3 = "SELECT nazwa, alergen FROM potrawy JOIN lista_alergenow USING(idPotrawy) JOIN alergeny USING(idAlergeny) WHERE idPotrawy = $ID;";
                $wynik = mysqli_query($polaczenie, $zapytanie3);
                while($wiersz = mysqli_fetch_array($wynik)) {
                    echo "$wiersz[1] ";
                }
            ?>
         </p>
         <h2>Składniki</h2>
         <ul>
            <li>Lorem 1 kg</li>
            <li>Ipsum 2 szt.</li>
            <li>Dolor 200 g</li>
            <li>Sit amet (szczypta)</li>
         </ul>
         <p>
            <?php
                $zapytanie4 = "SELECT przepis, plik FROM potrawy WHERE idPotrawy =$ID;";
                $wynik = mysqli_query($polaczenie, $zapytanie4);
                $wiersz = mysqli_fetch_array($wynik);
                echo $wiersz[0];
                $obraz = $wiersz[1];

            ?>
         </p>
    </main>
    <section style="background-image: url(<?php echo $obraz?>)">

        <h1>Blog Kulinarny</h1>
    </section>
</body>
</html>
<?php
$koniec = mysqli_close($polaczenie);
?>