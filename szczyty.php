<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Korona gór polskich</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header id="naglowek1">
        <img src="logo.png" alt="Logo">
    </header>
    <header id="naglowek2">
        <h1>Korona Gór Polskich</h1>
    </header>
    <main>
        <?php
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $polaczenie = mysqli_connect("localhost", "root", "", "korona");
            $zapytanie3 = "SELECT szczyty.plik, szczyty.nazwa, szczyty.wysokosc, szczyty.pasmo, opis.opis FROM szczyty JOIN opis ON szczyty.id = opis.szczyty_id WHERE szczyty.id = $id";
            $wynik3 = mysqli_query($polaczenie, $zapytanie3);
            while ($wiersz = mysqli_fetch_array($wynik3)) {
                echo "<img src='" . $wiersz['plik'] . "' alt='szczyt'>";
                echo "<h2>" . $wiersz['nazwa'] . "</h2>";
                echo "<h3>wysokość: " . $wiersz['wysokosc'] . " metrów n.p.m.</h3>";
                echo "<h3>pasmo górskie: " . $wiersz['pasmo'] . "</h3>";
                echo "<p>" . $wiersz['opis'] . "</p>";
            }
            mysqli_close($polaczenie);
        }
        ?>
    </main>
    <section>
        <?php
        $polaczenie = mysqli_connect("localhost", "root", "", "korona");
        $zapytanie2 = "SELECT plik, nazwa FROM szczyty LIMIT 10";
        $wynik2 = mysqli_query($polaczenie, $zapytanie2);
        while ($wiersz = mysqli_fetch_array($wynik2)) {
            echo "<img src='" . $wiersz['plik'] . "' alt='" . $wiersz['nazwa'] . "' class='miniatury'>";
        }
        mysqli_close($polaczenie);
        ?>
    </section>
    <footer id="stopka1">
        <h3>Kontakt</h3>
        <ul>
            <li>Zadzwoń do nas: 111 222 333</li>
            <li><a href="mailto:korona@gory.pl">Napisz do nas</a></li>
        </ul>
    </footer>
    <footer id="stopka2">
        <h3>&copy; Wykonane przez: Krystian Klekowski</h3>
    </footer>
</body>
</html>
