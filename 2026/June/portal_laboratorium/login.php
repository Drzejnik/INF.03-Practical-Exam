

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zaloguj się</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Portal laboratorium</h1>
    </header>
    <main class="mainlog">
        <h2>Zaloguj się do systemu</h2>
        <form action="login.php" method="post">
            <label for="login">Login:</label>
            <input type="text" name="login" id="login"><br>

            <label for="haslo">Hasło:</label>
            <input type="password" name="haslo" id="haslo"><br>
            <button type="submit" name="przy" id="zaloguj">Zaloguj</button>
        </form>
    </main>
    <footer><p>Wykonał: Mateusz Janik 5F</p></footer>
</body>
</html>